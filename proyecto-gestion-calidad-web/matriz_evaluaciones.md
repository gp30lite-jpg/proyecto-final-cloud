# Matriz de evaluaciones aplicadas

Sitio: `http://13.185.46.123/74150091_multisitio2/` — Red WordPress Multisitio "Instituto Jorge Basadre"
Fecha: 6 de diciembre de 2026, 16:33-16:34 UTC — evaluación como visitante anónimo, sin iniciar sesión.

| Tipo | Qué evalúa | Herramienta | Automatizada | Evidencia (capturas) | Reporte crudo | Resultado resumido |
|---|---|---|:---:|---|---|---|
| Rendimiento | LCP, CLS, TBT, tiempos de carga | Google PageSpeed Insights (Lighthouse 13.6.0) | Sí | `evidencias/psi_mobile_multisitio2.png`, `evidencias/psi_desktop_multisitio2.png` | `evidencias/raw/lighthouse_scores_multisitio2.json` | 100/100 móvil, 98/100 escritorio |
| Accesibilidad | Contraste, etiquetas, estructura | Google PageSpeed Insights (Lighthouse 13.6.0) | Sí | `evidencias/psi_mobile_multisitio2.png`, `evidencias/psi_desktop_multisitio2.png` | `evidencias/raw/lighthouse_scores_multisitio2.json` | 100/100 móvil, 95/100 escritorio |
| SEO | Títulos, meta descripción, indexación | Google PageSpeed Insights (Lighthouse 13.6.0) | Sí | `evidencias/psi_mobile_multisitio2.png`, `evidencias/psi_desktop_multisitio2.png` | `evidencias/raw/lighthouse_scores_multisitio2.json` | 90/100 en ambos — falta meta descripción |
| Enlaces y seguridad | Cabeceras HTTP, HTTPS, exposición de versión | securityheaders.com (Snyk) | Sí | `evidencias/securityheaders_multisitio2.png` | `evidencias/raw/securityheaders_raw_multisitio2.txt` | Nota F — 0 de 5 cabeceras de seguridad, sin HTTPS |
| Manual | Usabilidad, navegación, consistencia | Revisión heurística directa | No | `evidencias/f43_web_informatica_p2.png`, `f44_web_contabilidad_p2.png`, `f45_web_electronica_p2.png` | — (no aplica; evidencia es la propia captura) | Navegación correcta en los 3 subsitios; 1 hallazgo de usabilidad en portada de contabilidad |

Limitación declarada: el sitio se publica sobre una IP pública (13.185.46.123), no sobre un dominio, por lo que algunas herramientas de verificación de enlaces rotos orientadas a dominios no pudieron usarse directamente, y PageSpeed Insights no pudo invocarse por su API JSON desde este entorno de trabajo (el host `googleapis.com` está bloqueado por la política de red del entorno). El chequeo de enlaces se hizo de forma manual (ver columna Manual), confirmando que los tres subsitios y el endpoint `wp-json` de la API REST de WordPress responden correctamente. Los "reportes crudos" de rendimiento se entregan como un resumen estructurado (JSON) de los mismos valores reales mostrados en las capturas de PageSpeed Insights, y los de seguridad como una transcripción textual de las cabeceras crudas del reporte de securityheaders.com.

Interpretación y alcance completos: ver `Informe_Calidad_Web_InstitutoBasadre.docx` (o su versión en PDF), sección 3.
