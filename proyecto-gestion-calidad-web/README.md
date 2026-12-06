# Proyecto Final — Gestión de Calidad Web

**Curso:** Gestión de Calidad Web
**Docente:** Jhoan Benito Chite Quispe
**Equipo:** Giussepe GH Vela (DNI 74150091) y Ana Daniela Huacho
**Sitio evaluado:** http://13.185.46.123/74150091_multisitio2/ (red "Instituto Jorge Basadre", WordPress Multisitio en AWS EC2)
**Fecha de evaluación:** 6 de diciembre de 2026

> Esta carpeta es un proyecto independiente dentro del repositorio del curso. No mezcla archivos con otros proyectos de otros cursos (por ejemplo, la app del profe Marcos de Cloud Computing); todo lo de este proyecto vive aquí dentro.

## Por qué este sitio

El sitio evaluado es la red WordPress Multisitio "Instituto Jorge Basadre", desarrollada y desplegada en una instancia de AWS EC2 (Windows Server 2022 + Laragon + WP-CLI) como parte del curso Planes de Mejora, con el profesor Ángelo. Se reutiliza aquí como "el sitio desarrollado y desplegado" que pide la rúbrica de este curso, ya que cumple el requisito de estar publicado en una URL pública real y accesible.

## Qué hay en esta carpeta

```
proyecto-gestion-calidad-web/
├── README.md                              <- este archivo
├── Informe_Calidad_Web_InstitutoBasadre.docx   <- informe técnico completo (editable)
├── Informe_Calidad_Web_InstitutoBasadre.pdf    <- el mismo informe, en PDF (formato que pide la rúbrica)
├── matriz_evaluaciones.md                 <- matriz resumen de los 5 tipos de evaluación aplicados
├── evidencias/                            <- capturas reales de cada evaluación
│   ├── psi_mobile_multisitio2.png         <- PageSpeed Insights, versión móvil
│   ├── psi_desktop_multisitio2.png        <- PageSpeed Insights, versión escritorio
│   ├── securityheaders_multisitio2.png    <- reporte de cabeceras de seguridad (nota F)
│   ├── f43_web_informatica_p2.png         <- captura real: subsitio informática
│   ├── f44_web_contabilidad_p2.png        <- captura real: subsitio contabilidad
│   ├── f45_web_electronica_p2.png         <- captura real: subsitio electrónica
│   ├── chart1_lighthouse_scores.png       <- gráfico 1 del informe
│   ├── chart2_timing_metrics.png          <- gráfico 2 del informe
│   └── raw/                               <- reportes "crudos" (datos, no solo capturas)
│       ├── lighthouse_scores_multisitio2.json      <- puntajes y métricas reales en JSON
│       └── securityheaders_raw_multisitio2.txt     <- cabeceras crudas y hallazgos en texto
└── diapositivas/
    └── Presentacion_Calidad_Web.pptx
```

## Tipos de evaluación aplicados (4 mínimo exigidos; aquí van 5)

| # | Tipo | Herramienta | Automatizada |
|---|------|-------------|:---:|
| 1 | Rendimiento | Google PageSpeed Insights (Lighthouse 13.6.0) | Sí |
| 2 | Accesibilidad | Google PageSpeed Insights (Lighthouse 13.6.0) | Sí |
| 3 | SEO | Google PageSpeed Insights (Lighthouse 13.6.0) | Sí |
| 4 | Enlaces y seguridad | securityheaders.com (Snyk) | Sí |
| 5 | Manual | Revisión heurística directa, con capturas reales | No |

Detalle completo, hallazgos, diagnóstico y plan de mejora: ver `Informe_Calidad_Web_InstitutoBasadre.docx`.

## Cómo reproducir estas evaluaciones

1. Rendimiento/Accesibilidad/SEO: entrar a https://pagespeed.web.dev/, pegar `http://13.185.46.123/74150091_multisitio2/` y analizar (pestañas Mobile y Desktop por separado).
2. Enlaces y seguridad: entrar a https://securityheaders.com/, pegar la misma URL con "Follow redirects" activado.
3. Manual: navegar los tres subsitios (`/informatica/`, `/contabilidad/`, `/electronica/`) desde un navegador fuera del servidor, y comparar con las capturas de `evidencias/`.

## Uso responsable de datos y credenciales

- El sitio evaluado no contiene datos personales de terceros ni información sensible: es contenido educativo de demostración.
- No se usó ninguna credencial de administrador de WordPress para esta evaluación; todo se hizo como visitante anónimo, sin iniciar sesión.
- Las contraseñas reales de la red (usadas en el otro curso) no están en este repositorio ni en ningún archivo de esta carpeta.

## Créditos

- Sitio evaluado: proyecto conjunto Giussepe GH Vela / Ana Daniela Huacho, curso Planes de Mejora (docente Ángelo).
- Herramientas de evaluación: Google PageSpeed Insights / Lighthouse (Google), Security Headers (Snyk), bajo sus respectivos términos de uso públicos y gratuitos.
