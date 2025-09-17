ATTENTION : Bug avec laragon et apache

Si vous mettez le contenu de ce répertoire dans un nouveau projet laragon sans avoir au préalable accédé à ce même répertoire, une erreur de boucle infinie va se produire au niveau des redirection dans les fichiers .htaccess.

Pour ne pas rencontrer ce bug, il faut suivre les étapes suivantes :

1 - Créer un nouveau dossier dans le répertoire www de laragon pour votre projet
2 - (Re)démarrer le serveur web (apache)
3 - Créer un fichier index.php dans le répertoire de votre projet et y mettre un simple <?= "Hello Wolrd!" ?>
4 - Accéder à ce site via votre navigateur web e visualiser votre superbe "Hello World!"
5 - Supprimer maintenant le fichier index.php du répertoire de votre projet
6 - Mettre dans le répertoire de votre projet les fichiers sources joints à ce README
