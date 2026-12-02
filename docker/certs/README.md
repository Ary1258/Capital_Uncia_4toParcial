# Certificados TLS

Opcional. Descarga el **CA Certificate** de tu servicio MySQL en Aiven
(Overview → Connection information → CA Certificate) y guárdalo aquí como
`aiven-ca.pem`.

Después define en Render:

```
MYSQL_ATTR_SSL_CA=/var/www/html/docker/certs/aiven-ca.pem
```

Con eso el tráfico PHP → Aiven viaja cifrado. El certificado es público y puede
versionarse en Git.
