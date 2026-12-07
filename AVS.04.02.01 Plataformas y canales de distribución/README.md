# Flujo_simulado — LogiRuta

Archivos de simulación de los workflows de GitHub Actions de la actividad AVS.04.02.01. Las aplicaciones no están programadas: estos archivos son plantillas que muestran cómo se automatizaría el despliegue.

## Archivos

- `.github/workflows/android.yml` — compila los AAB de LogiRuta Conductor y LogiRuta Cliente con Gradle, los firma con el keystore y los sube a Google Play Console: Conductor al canal interno y Cliente a producción (en borrador, con aprobación humana).
- `.github/workflows/ios.yml` — archiva el proyecto de LogiRuta Cliente con Xcode 26, exporta el IPA firmado y lo sube a TestFlight. El IPA de Conductor se genera con los mismos pasos (esquema LogiRutaConductor) y se distribuye como app personalizada por Apple Business Manager.

## Cuándo se dispara cada workflow

- Al crear una etiqueta de versión (`v1.0.0`, `v1.1.0`...), se corre el despliegue.
- Con `workflow_dispatch` se puede correr a mano desde la pestaña Actions.
- El trabajo de Cliente a producción pide aprobación de una persona antes de ejecutarse.

## Secretos que necesita el repositorio

Se configuran en Settings > Secrets and variables > Actions. Ninguno de estos valores es real en esta entrega.

| Secreto | Qué guarda |
| --- | --- |
| KEYSTORE_BASE64 | El keystore de Android codificado en Base64 |
| KEYSTORE_PASSWORD | La contraseña del keystore |
| KEY_ALIAS | El alias de la clave de subida |
| KEY_PASSWORD | La contraseña de la clave de subida |
| PLAY_SERVICE_ACCOUNT_JSON | La cuenta de servicio de Google Cloud para subir a Play Console |
| IOS_CERTIFICATES_P12 | El certificado de distribución de Apple (.p12) en Base64 |
| IOS_CERTIFICATES_P12_PASSWORD | La contraseña del certificado .p12 |
| ASC_KEY_ID | El ID de la clave de API de App Store Connect |
| ASC_ISSUER_ID | El ID del emisor de App Store Connect |
| ASC_PRIVATE_KEY | La clave privada .p8 de App Store Connect |

## Qué nunca se sube al repositorio

- El keystore (`.jks`) ni sus contraseñas.
- Los certificados `.p12` ni las claves `.p8`.
- Ningún archivo con contraseñas ni cuentas de servicio en texto plano.
- Los archivos compilados (`.aab`, `.apk`, `.ipa`): esos se suben a las tiendas, no al repositorio.
