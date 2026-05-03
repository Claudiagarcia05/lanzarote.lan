# lanzarote2026
Alumnos 2DAW

## Estado del proyecto

El proyecto esta preparado para trabajar contra la base de datos `zonzamas`.

Configuracion por defecto en `config/app.php`:

- Host: `127.0.0.1`
- Puerto: `3307`
- Base de datos: `zonzamas`
- Usuario: `root`
- Password: `` (vacio)

Tambien puedes sobreescribirlo con variables de entorno:

- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`
- `DB_CHARSET`

## Activar lanzarote.lan en Apache

### Linux (Apache2)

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

### Windows (XAMPP)

1. Copiar el virtual host:

```powershell
copy deploy\\apache\\lanzarote.lan.conf C:\\xampp\\apache\\conf\\extra\\lanzarote.lan.conf
```

2. Editar `C:\\xampp\\apache\\conf\\httpd.conf` y verificar:

- `LoadModule rewrite_module modules/mod_rewrite.so`
- `Include conf/extra/lanzarote.lan.conf`

3. Editar `C:\\Windows\\System32\\drivers\\etc\\hosts` (como Administrador) y anadir:

```text
127.0.0.1 lanzarote.lan www.lanzarote.lan
```

4. Reiniciar Apache desde el panel de XAMPP.

## Comprobacion rapida

Abrir en navegador:

- http://lanzarote.lan/
- http://lanzarote.lan/usuarios/
- http://lanzarote.lan/calendario/
