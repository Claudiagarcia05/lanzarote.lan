# lanzarote2026
Alumnos 2DAW

## Estado del proyecto

El proyecto esta preparado para trabajar contra la base de datos `cifpzonzamas`.

Configuracion por defecto en `config/app.php`:

- Host: `127.0.0.1`
- Base de datos: `cifpzonzamas`
- Usuario: `claudia_autoelectro`
- Password: `1979`

Tambien puedes sobreescribirlo con variables de entorno:

- `DB_HOST`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`
- `DB_CHARSET`

## Activar lanzarote.lan en Apache

1. Copiar virtual host:

```bash
sudo cp deploy/apache/lanzarote.lan.conf /etc/apache2/sites-available/lanzarote.lan.conf
```

2. Activar sitio y mod_rewrite:

```bash
sudo a2ensite lanzarote.lan.conf
sudo a2enmod rewrite
sudo systemctl reload apache2
```

3. Anadir entrada en hosts:

```bash
echo "127.0.0.1 lanzarote.lan www.lanzarote.lan" | sudo tee -a /etc/hosts
```

Tambien puedes usar el script auxiliar:

```bash
./scripts/configure-hosts.sh
```

## Comprobacion rapida

Abrir en navegador:

- http://lanzarote.lan/
- http://lanzarote.lan/usuarios/
- http://lanzarote.lan/calendario/
