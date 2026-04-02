
Pour l'installation, il faut récupérer le repository :
- Cloner avec SSH
```shell  
$ git clone git@gricad-gitlab.univ-grenoble-alpes.fr:iut2-info-stud/2024-s3/s3.01/team-05/rendus.git  
```  
- Cloner avec HTTPS
```shell  
$ git clone https://gricad-gitlab.univ-grenoble-alpes.fr/iut2-info-stud/2024-s3/s3.01/team-05/rendus.git  
```  
- Ou alors en téléchargent le tar.gz  
  [![Télécharger](https://img.shields.io/badge/T%C3%A9l%C3%A9charger-Fichier-blue)](https://gricad-gitlab.univ-grenoble-alpes.fr/iut2-info-stud/2024-s3/s3.01/team-05/rendus/-/archive/master/rendus-master.tar.gz)


## Configuration
Il suffit ensuite de déplacer le dossier `ludi-map` dans le répertoire de votre serveur web.
1. Pour apache2, il suffit de créer un fichier de configuration dans le répertoire `/etc/apache2/sites-available/` avec le contenu suivant :
```apacheconf
<VirtualHost *:80>
	#ServerName www.example.com
	DocumentRoot /chemin/absolu/vers/le/dossier/ludi-map
	ErrorLog ${APACHE_LOG_DIR}/error.log
</VirtualHost>
```
2. Pour caddy, il suffit de modifier le fichier de configuration dans le répertoire `/etc/caddy/caddyfile` avec le contenu suivant :
```caddyfile
:80 {
  Set this path to your site's directory.
  root * /chemin/absolu/vers/le/dossier/ludi-map

  Enable the static file server.
  file_server
  }
```
3. Pour nginx, il suffit de modifier le fichier de configuration dans le répertoire `/etc/nginx/nginx.conf` avec le contenu suivant :
```nginxconf
http {
    # configuration of HTTP virtual server 1
    server {
        listen 80;
        root /chemin/absolu/vers/le/dossier/ludi-map
    }
}
```
Il suffit ensuite de redémarrer le serveur web pour que les modifications soient prises en compte.
Puis de modifier le fichier `ludi-map/controler/dao.class.php` pour qu'il corresponde à votre base de données.

```php
  private static string $Database = 'nom_du_systeme_de_la_BD:host=IP.DE.LA.BD;port=PortDeLaBD;dbname=Nom_De_La_BD';
  private static string $User = 'IdentifiantDeLaBD';
  private static string $Password = 'MotDePasseDeLaBD';
```

