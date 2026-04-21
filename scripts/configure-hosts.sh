#!/usr/bin/env bash
set -e

HOSTS_LINE="127.0.0.1 lanzarote.lan www.lanzarote.lan"

if grep -qE "(^|\s)lanzarote\.lan(\s|$)" /etc/hosts; then
    echo "La entrada de hosts para lanzarote.lan ya existe."
else
    echo "$HOSTS_LINE" | sudo tee -a /etc/hosts >/dev/null
    echo "Entrada anadida en /etc/hosts"
fi

echo "Para activar el virtual host en Apache ejecuta:"
echo "sudo cp deploy/apache/lanzarote.lan.conf /etc/apache2/sites-available/lanzarote.lan.conf"
echo "sudo a2ensite lanzarote.lan.conf"
echo "sudo a2enmod rewrite"
echo "sudo systemctl reload apache2"
