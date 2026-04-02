# Ludi-Map
## -> SAÉ 3·01
<img src="./ludi-map/assets/img/logo.png" width="150" height="150">

![Static Badge](https://img.shields.io/badge/license-CC_BY_SA_4.0-ED592F?style=for-the-badge&logo=creativecommons&logoColor=white)
![Static Badge](https://img.shields.io/badge/made_with-php8.27-%23777BB4?style=for-the-badge&logo=php)
![Static Badge](https://img.shields.io/badge/made_with-HTML5-%23E34F26?style=for-the-badge&logo=html5)
<br>
![Static Badge](https://img.shields.io/badge/made_with-CSS3-%231572B6?style=for-the-badge&logo=css3&logoColor=663399)
![Static Badge](https://img.shields.io/badge/made_with-JavaScript-%23F7DF1E?style=for-the-badge&logo=javascript)
![Static Badge](https://img.shields.io/badge/made_with-Scss-%23CC6699?style=for-the-badge&logo=sass)
<br>
![Static Badge](https://img.shields.io/badge/thanks_to-PostgreSQL-4169E1?style=for-the-badge&logo=postgresql)
![Static Badge](https://img.shields.io/badge/Thanks_to-Apache-D22128?style=for-the-badge&logo=apache&logoColor=D22128&logoSize=auto)
![Static Badge](https://img.shields.io/badge/Thanks_to-Debian-A81D33?style=for-the-badge&logo=debian&logoColor=A81D33&logoSize=auto)

## Sommaire

- [Equipe](#equipe_v)
- [Introduction](#introduction)
- [Présentation du projet](#présentation-du-projet)
- [Prérequis](#prérequis)
- [Installation](#installation)
- [Organisation du dépôt](#organisation-du-dépôt)

## Equipe_V
	Mapper's

### Chef du projet

METAYER Kylian

### Membres :

- LIZZI Antonin
- WOUTERS Valentin
- LE FOL Johan
- REYMOND Thomas
- FAURE Lukas
  
## Introduction
Ce projet liée à la SAÉ 3·01 à pour but de valoriser le patrimoine culturel de l'Auvergne-Rhône-Alpes.  
Lien : https://192.168.14.124/  
Le site étant sur le serveur assr, seules les machines connectées dans l’intranet de l’IUT2 ou passant par le biais d’un tunnel ssh peuvent se connecter au site.

## Présentation-du-projet
Notre projet consiste à créer une carte interactive de la région Auvergne-Rhône-Alpes. Cette carte permettra de visualiser les différents lieux culturels de la région. L'utilisateur pourra cliquer sur un lieu pour obtenir des informations sur celui-ci. Il pourra également filtrer les lieux par catégorie (musée, château, etc.) et par département.

## Prérequis

Pour pouvoir mettre en place ce site, il faut avoir un serveur web ([apache2](https://httpd.apache.org/), [caddy](https://caddyserver.com/), [nginx](https://nginx.org/en/)), de php d'installé (de préférence [PHP 8.3](https://www.php.net/downloads.php#v8.3.16)) ainsi qu'une base de données (testé sur [postegreSQL](https://www.postgresql.org/download/)).

## Installation

Vous pouvez, vous référez à [INSTALL.md](./INSTALL.md) pour l'installation du projet.

## Organisation-du-dépôt
Ce dépôt est organisé comme suit:

```console
├── rendus
├── ludi-map/    
│   └── assets/    
│       └── img/    
│           └── xxx.png    
│           └── xxx.svg    
│       └── script/    
│           └── xxx.js    
│       └── style/    
│           └── _xxx.scss    
│           └── style.scss    
│           └── style.css    
│           └── style.css.map    
│   └── controler/    
│       └── xxx.ctrl.php    
│   └── framework/    
│       └── view.fw.php    
│   └── model/    
│       └── dao.class.php    
│       └── xxx.class.php    
│   └── test/    
│       └── xxx.test.php    
│   └── view/    
│       └── xxx.view.php    
│   └── index.php    
├── .gitattributes    
├── .gitignore    
└── README.md    
```
