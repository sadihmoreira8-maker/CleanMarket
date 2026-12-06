import streamlit as st
import pandas as pd
import mysql.connector
import plotly.express as px
from mlxtend.frequent_patterns import apriori, association_rules
from sklearn.cluster import KMeans
from sklearn.preprocessing import StandardScaler
from sklearn.metrics import silhouette_score

st.set_page_config(page_title="CleanMarket - Dashboard", layout="wide")

DB = dict(host="localhost", port=3306, user="root", password="", database="cleanmarket_prueba")

CONSULTA = """
SELECT v.id_venta, v.fecha, v.metodo_pago, v.id_cliente,
       p.nombre AS producto, c.nombre AS categoria,
       d.cantidad, d.precio_unitario, d.subtotal
FROM ventas v
JOIN detalle_ventas d ON d.id_venta = v.id_venta
JOIN productos p ON p.id_producto = d.id_producto
JOIN categorias c ON c.id_categoria = p.id_categoria
"""

@st.cache_data(ttl=60)
def cargar():
    conn = mysql.connector.connect(**DB)
    cur = conn.cursor()
    cur.execute(CONSULTA)
    df = pd.DataFrame(cur.fetchall(), columns=[c[0] for c in cur.description])
    conn.close()
    df["precio_unitario"] = df["precio_unitario"].astype(float)
    df["subtotal"] = df["subtotal"].astype(float)
    df["fecha"] = pd.to_datetime(df["fecha"])
    df["mes"] = df["fecha"].dt.to_period("M").astype(str)
    return df

df = cargar()

st.title("CleanMarket - Dashboard de ventas y minería de datos")
st.caption("Datos leídos en vivo desde MySQL (base cleanmarket_prueba)")
c1, c2, c3, c4 = st.columns(4)
c1.metric("Ventas", df["id_venta"].nunique())
c2.metric("Ingresos ($)", f"{df['subtotal'].sum():,.2f}")
c3.metric("Unidades vendidas", int(df["cantidad"].sum()))
c4.metric("Productos distintos", df["producto"].nunique())

tab1, tab2, tab3 = st.tabs(["Ventas", "Reglas de asociación (Apriori)", "Grupos de productos (K-Means)"])

with tab1:
    a, b = st.columns(2)
    por_mes = df.groupby("mes")["subtotal"].sum().reset_index()
    a.plotly_chart(px.bar(por_mes, x="mes", y="subtotal", title="Ingresos por mes"), use_container_width=True)
    pago = df.groupby("metodo_pago")["id_venta"].nunique().reset_index(name="ventas")
    b.plotly_chart(px.pie(pago, names="metodo_pago", values="ventas", title="Ventas por método de pago"), use_container_width=True)
    top = df.groupby("producto")["cantidad"].sum().nlargest(10).reset_index()
    st.plotly_chart(px.bar(top, x="cantidad", y="producto", orientation="h", title="Top 10 productos por unidades"), use_container_width=True)

with tab2:
    soporte = st.slider("Soporte mínimo", 0.005, 0.05, 0.01, 0.005)
    canasta = df.groupby(["id_venta", "producto"])["cantidad"].sum().unstack(fill_value=0) > 0
    frecuentes = apriori(canasta, min_support=soporte, use_colnames=True)
    if len(frecuentes) == 0:
        st.warning("No hay conjuntos frecuentes con ese soporte. Prueba un valor más bajo.")
    else:
        reglas = association_rules(frecuentes, metric="lift", min_threshold=1)
        if len(reglas) == 0:
            st.warning("No hay reglas con ese soporte. Prueba un valor más bajo.")
        else:
            reglas["si compra"] = reglas["antecedents"].apply(lambda s: ", ".join(sorted(s)))
            reglas["entonces compra"] = reglas["consequents"].apply(lambda s: ", ".join(sorted(s)))
            reglas = reglas.sort_values("lift", ascending=False)
            st.write(f"Reglas encontradas: {len(reglas)}")
            st.dataframe(reglas[["si compra", "entonces compra", "support", "confidence", "lift"]].round(3), use_container_width=True)

with tab3:
    prod = df.groupby("producto").agg(
        unidades=("cantidad", "sum"), ingresos=("subtotal", "sum"),
        ventas=("id_venta", "nunique"), precio_prom=("precio_unitario", "mean")).reset_index()
    X = StandardScaler().fit_transform(prod[["unidades", "ingresos", "ventas", "precio_prom"]])
    k = st.slider("Número de grupos (k)", 2, 6, 3)
    km = KMeans(n_clusters=k, n_init=10, random_state=42).fit(X)
    prod["grupo"] = km.labels_.astype(str)
    st.write(f"Coeficiente de silueta: {silhouette_score(X, km.labels_):.3f}")
    st.plotly_chart(px.scatter(prod, x="unidades", y="ingresos", color="grupo", hover_name="producto",
                               title=f"Grupos de productos (k={k})"), use_container_width=True)
    st.dataframe(prod.round(2), use_container_width=True)