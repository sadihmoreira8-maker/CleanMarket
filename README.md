# CleanMarket

## Descripción del proyecto

CleanMarket es un sistema de gestión de compras, ventas e inventario con minería de datos, desarrollado para un minimercado de artículos de limpieza y aseo personal.

## Información académica

- Universidad: Universidad Laica Eloy Alfaro de Manabí.
- Extensión: El Carmen.
- Carrera: Ingeniería de Software.
- Asignatura: Minería de Datos.
- Año: 2026.

## Integrantes y responsabilidades

| Integrante | Componente |
|---|---|
| Sadih Moreira Cedeño | Base de datos, liderazgo e integración |
| Elizabeth Cruz | Aplicación web |
| Katherine Montalvan | Minería de datos y dashboard |

## Componentes del proyecto

### Componente 1: Base de datos

Base de datos relacional desarrollada en MySQL.

- 9 tablas relacionadas.
- 9 claves primarias.
- 9 claves foráneas.
- 5 restricciones UNIQUE.
- 10 restricciones CHECK.
- 1.001 ventas registradas.
- 2.298 detalles de ventas.
- 3.377 registros totales.
- 604 combinaciones diferentes en las 1.000 ventas históricas simuladas.

### Componente 2: Aplicación web

Aplicación desarrollada en PHP para gestionar:

- Categorías.
- Productos.
- Clientes.
- Proveedores.
- Empleados.
- Compras.
- Ventas.
- Inventario.

### Componente 3: Minería de datos

Análisis desarrollado mediante Python y Google Colab.

- Extracción, transformación y limpieza de datos (ETL).
- Algoritmo Apriori.
- Algoritmo K-Means.
- Dashboard interactivo con Streamlit.
- Conexión directa con MySQL.

## Tecnologías utilizadas

- MySQL.
- PHP.
- HTML, CSS y Bootstrap.
- WampServer.
- Python.
- Google Colab.
- Pandas.
- Streamlit.
- Plotly.
- Mlxtend.
- Scikit-learn.
- GitHub.

## Instalación de la base de datos

1. Iniciar WampServer.
2. Abrir phpMyAdmin.
3. Crear una base de datos vacía llamada cleanmarket.
4. Importar el archivo cleanmarket.sql.
5. Verificar que existan las nueve tablas.

Si existe una base anterior, realizar un respaldo antes de importar.

## Ejecución de la aplicación web

1. Copiar la carpeta CleanMarket en C:\wamp64\www.
2. Verificar la conexión en config/db.php.
3. Configurar el nombre de la base de datos correspondiente.
4. Abrir http://localhost/CleanMarket/

## Ejecución del dashboard

Abrir CMD dentro de la carpeta Mineria_Datos.

Instalar las dependencias:

    python -m pip install -r requirements.txt

Ejecutar el dashboard:

    python -m streamlit run dashboard.py

Abrir en el navegador:

    http://localhost:8501

Configurar la conexión de dashboard.py según el nombre de la base de datos instalada.

Las pruebas locales se realizaron utilizando cleanmarket_prueba. Para una instalación nueva se recomienda utilizar cleanmarket y configurar ambos componentes con el mismo nombre.

## Resultados obtenidos

| Indicador | Resultado |
|---|---:|
| Ventas analizadas | 1.001 |
| Ingresos totales | $12.070,00 |
| Unidades vendidas | 4.598 |
| Productos diferentes | 24 |
| Reglas de asociación Apriori | 50 |
| Soporte mínimo | 0,01 |
| Grupos K-Means | 3 |
| Coeficiente de silueta | 0,341 |

## Documentación y evidencias

El repositorio contiene:

- Archivo SQL de la base de datos.
- Diccionario de datos.
- Evidencias de funcionamiento.
- Código fuente de la aplicación web.
- Notebook de minería de datos.
- Archivo CSV.
- Dashboard en Python.
- Bitácora de IA del componente de minería de datos.
- Dependencias e instrucciones de ejecución.

## Conclusión

CleanMarket integra la gestión de información comercial con técnicas de minería de datos, permitiendo analizar las ventas, identificar asociaciones entre productos y generar agrupamientos para apoyar la toma de decisiones.

Los datos utilizados son simulados con fines académicos, por lo que los resultados no representan el comportamiento de clientes reales.

## Componente 4 - Entrega final

### Preprocesamiento de datos (ETL)

- Verificación de valores nulos y duplicados.
- Detección de valores atípicos mediante IQR.
- Codificación One-Hot Encoding.
- Estandarización mediante StandardScaler.

### Modelos de minería de datos

- Apriori: 50 reglas de asociación con soporte mínimo de 0.01.
- K-Means: 3 grupos de productos.
- Evaluación mediante soporte, confianza, lift y coeficiente de silueta.
- Evaluación de hiperparámetros y estabilidad.

### Prueba de integración

Se registró una venta de prueba desde la aplicación web,
verificando su almacenamiento y actualización en el
dashboard conectado a MySQL.

| Indicador | Antes | Después |
|---|---:|---:|
| Ventas | 1001 | 1002 |
| Ingresos | $12070.00 | $12074.50 |
| Unidades vendidas | 4598 | 4601 |
| Productos | 24 | 24 |

### Resultados del dashboard actualizado

- Apriori: 50 reglas de asociación.
- K-Means: 3 grupos de productos.
- Coeficiente de silueta: 0.342.
- Conexión con MySQL verificada.

### Cuaderno actualizado

El cuaderno correspondiente al C4 se encuentra en
la carpeta de minería de datos del repositorio.

### Metodología

El proyecto se desarrolla mediante CRISP-DM,
integrando la comprensión del negocio, comprensión
de los datos, preparación, modelado, evaluación
y despliegue.

Los datos utilizados son simulados con fines académicos.
