<?php ob_start('ob_gzhandler');
$date_creation = "26/10/2025";
$date_maj = "03/12/2026";

// NAVIGATION
$RelBasePath = "../../";
$title = "Commandes utiles - Linux - Informatique [GEPApiR]";

require_once($RelBasePath . 'communs/header1.inc.php');
require_once($RelBasePath . 'communs/highlight.inc.php');
require_once($RelBasePath . 'communs/toc/toc-js.inc.html');
require_once($RelBasePath . 'communs/header2.inc.php');
?>

<h1>
    <?
    require_once('../info_h1.inc');
    ?><br>
    Linux - Commandes utiles
</h1>



<?
require_once($RelBasePath . 'communs/dates.inc.php');
?>



<?
require_once($RelBasePath . 'communs/toc/toc-html.inc.html');
?>



<?= writeHR() ?>



<h2>Introduction</h2>

<p>
    En utilisant occasionnellement la ligne de commande sur des serveurs, j'ai eu besoin d'un "pense-bête" pour retrouver rapidement 
    les commandes utiles. J'ai fini par décider de le partager sur mon site, si jamais ça peut être utile à d'autres ! 
</p>
<p>
    Cette liste est très adaptée à mes usages, et sans doute pas aux vôtres... Peut-être vous servira-t-elle de base ! <br>
    Souvent, ce genre de besoin est rempli par des "cheat sheets"... mais je n'en ai jamais trouvé de 
    suffisamment adaptée à mes besoins...
</p>
<p class="callout" data-variant="tip">
    Le site de référence des cheat sheets en regroupe plusieurs pour la <abbr title="Command Line Interface">CLI</abbr> Linux : <a href="https://cheatography.com/tag/commandline/">20 Commandline Cheat Sheets - Cheatography.com: Cheat Sheets For Every Occasion</a>.
</p>



<?= writeHR() ?>



<h2>Opérations usuelles</h2>

<h3>Contenu fichier</h3>

<h4 id="cat_more_less"><code>cat</code>, <code>more</code>, <code>less</code></h4>

<p>Quelles différences ?</p>

<table>
    <thead>
        <tr>
            <th>Outil</th>
            <th>Scrolling</th>
            <th>Recherche</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th>cat</th>
            <td>❌ (sortie directement dans la console)</td>
            <td>❌</td>
        </tr>
        <tr>
            <th>more</th>
            <td>2 sens : <kbd>entrée</kbd> pour ligne suivante, <kbd>espace</kbd> pour page suivante, <kbd>b</kbd> pour page précédente</td>
            <td>idem VI</td>
        </tr>
        <tr>
            <th>less</th>
            <td>2 sens : idem more + <kbd>flèches</kbd> du clavier</td>
            <td>idem VI</td>
        </tr>
    </tbody>
</table>

<p class="callout" data-variant="note">
    À noter que <code>less</code> est utilisé pour toutes les pages <code>man</code> !
</p>

<p class="callout" data-variant="info">Article intéressant au sujet de ces 3 commandes : <a href="https://www.baeldung.com/linux/files-cat-more-less">Viewing Files in Linux Using cat, more, and less | Baeldung on Linux</a></p>

<p class="callout" data-variant="tip">
    Il existe bat, qui apporte beaucoup d'améliorations dont la coloration syntaxique !<br>
    Voir le site officiel : <a href="https://github.com/sharkdp/bat">sharkdp/bat: A cat(1) clone with wings.</a><br>
    Ou cet article sur le site de Stéphane Robert : <a href="https://blog.stephane-robert.info/docs/outils/fichiers/bat/">bat, un cat survitaminé</a>
</p>

<h4 id="edition">Édition de fichiers</h4>

<p class="callout" data-variant="info">
    Voir <a href="vi.php">la page dédiée sur ce site</a> !
</p>


<h4 id="logs">Exploitation de logs : <code>tail</code>, <code>head</code></h4>

<p>Les commandes <code>head</code> et <code>tail</code> pour voir contenu en début ou fin de fichier. Par défaut, les 2 commandes affichent 10 lignes, pour changer ce nombre utiliser <code>-n &lt;nb_lignes></code> ou simplement <code>-&lt;nb_lignes></code> (ancienne syntaxe).<br>
Le paramètre <code>f</code> permet de rafraichir en continu, pratique pour suivre un log par exemple !</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
tail -2000f wildfly/standalone/log/server.log
tail -2000f wildfly/standalone/log/server.log | grep "fr.mycompany.product."

<commande> | head
<commande> | tail
<commande> | tail -n 100
    
watch <commande> # rafraichit l'affichage de la commande toutes les 2 secondes
# -d pour surligner les différences entre chaque rafraichissement
# -n <secondes> indique une période de rafraichissement personnalisée (le défaut est de 2s)
   
tail -f <fichier> | grep --line-buffered "chaine" | tee -a output.log # la sortie est affichée dans stdout et également envoyée dans output.log en append (paramètre a)
# --line-buffered : permet de ne pas attendre la fin du buffer pour afficher les résultats (sinon on aura un décalage qui peut être important : buffer de 4Ko)

<commande> 2>&1 # renvoie stderr et stdout
BASH
);?></code></pre>


<h4>Redirections</h4>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
echo "Hello world" > fichier.txt  # écrase
echo "Ligne 2" >> fichier.txt     # ajoute à la fin (append)

commande 2> errors.log      # redirige stderr uniquement
commande > output.log 2>&1  # redirige stdout ET stderr vers output.log
BASH
);?></code></pre>

<p class="callout" data-variant="info">
    Un billet sur le blog de Korben listant ces redirections avec pas mal de détails : <a href="https://korben.info/redirections-bash-qui-sauvent-ta-vie.html">Shells Unix - 5 redirections que vous copiez sans comprendre - Korben</a>
</p>



<h3 id="tree">Contenu arborescence</h3>


<h4>Liste fichiers</h4>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
ls -lh
# ls -l = ll (long listing)
# h = human readable : tailles en Ko, Mo, Go

ls -d my_dirs_*
# d = affiche les répertoires eux-mêmes plutôt que leur contenu
BASH
);?></code></pre>


<h4 id="comptage">Comptage</h4>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
<commande> | wc -l # l = nombre de lignes
BASH
);?></code></pre>


<h4>Analyse arborescence</h4>

<p>Avec la commande <code>tree</code> on peut afficher le contenu d'une arborescence</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
tree -adugph ~/Documents/logs | less
# a = all
# d = uniquement répertoire
# l = suit les symlinks
# f = affiche le chemin complet
# L = nb max niveaux, exemple -L 2
# u = affiche user
# g = affiche group
# p = affiche type et permissions
# s = affiche la taille en octets
# h = affiche la taille "human readable"
# --du = taille cumulée
# c = trie par date de dernier changement de statut
# t = trie par date de dernière modification
# r = ordre inverse
BASH
);?></code></pre>

<h4>Copie répertoire</h4>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
cp -r /my_directory <target>

cp -a source/. destination
# a = preserve file attrib + symlinks, inclut -r
# . = copie aussi fichiers / dossiers cachés
BASH
);?>
</code></pre>

<p class="callout" data-variant="info">
    Les paramètres <code>-r</code> et <code>-R</code> sont équivalents, cf <a href="https://manpages.debian.org/trixie/coreutils/cp.1.en.html#R">page man</a>
</p>


<h4 id="mv">Déplacement répertoires / fichiers</h4>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
mv file1 file2 file3 file4 target_directory 
mv *.jpg *.png target_directory 

mv rapport.{txt,md}   # renomme un txt en md
mv config.yml{,.bak}  # ajoute une extension

mv -v *.log archive/  # affiche chaque fichier déplacé

mv -u file target_directory # ne déplace que si le fichier source est plus récent que la cible
mv -n file target_directory # n'écrase pas

mv dir1 dir2                        # si dir2 existe, on obtiendra dir2/dir1, sinon dir1 est renommé en dir2
mv -T dir1 dir2                     # renomme dir1 en dir2, échoue si dir2 est un répertoire non vide ou un fichier
mv -t target_directory file1 file2  # inverse les paramètres source et destination, utile pour passer à xargs ou find par exemple !
BASH
);?></code></pre>


<h4>Liens symboliques</h4>

<p>Création lien symbolique :</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
ln -s target_directory symlink_name
# s = lien symbolique plutôt que physique
# target_directory = relatif à l'emplacement de symlink

ln -sr subdir/target_directory subdir/symlink_name
ln -s target_directory subdir/symlink_name
# r = target_directory relatif au répertoire courant (et non à l'emplacement du symlink)
BASH
);?></code></pre>





<h3 id="permissions">Permissions</h3>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
chmod +wx <fichier> # ajout à tous droits d'écriture et exécution
# options possibles :
# u = user (propriétaire)
# g = group
# o = others
# a = tout le monde
# + / - / = (égal : écrase)
# r / w / x
chmod g+x <fichier> # droit d'exécution au groupe

chown -R www-data .           # pour le dossier courant et récursivement change le propriétaire
chown -R :www-data .          # pour le dossier courant et récursivement change le groupe
chown -R www-data:www-data .  # pour le dossier courant et récursivement change groupe et propriétaire

sudo usermod -a -G www-data pierre # ajoute le groupe www-data à l'utilisateur pierre, prend effet à la prochaine ouverture de session
BASH
);?></code></pre>


<h3 id="historique">Historique commandes</h3>

<p class="callout" data-variant="info">Sur le shell le raccourci <kbd>Ctrl</kbd>+<kbd>R</kbd> permet de rechercher dans l'historique des commandes. Indispensable !</p>

<p>Et d'autres commandes utiles :</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
history     # historique des commandes
cd -        # bascule sur le répertoire précédent
cd $OLDPWD  # idem mais avec var d'env
BASH
);?></code></pre>

<p class="callout" data-variant="tip">
    Les variables d'environnement <code>PWD</code> et <code>OLDPWD</code> sont automatiquement remplies par le shell.<br>
    Une page sur le sujet : <a href="https://techpiezo.com/linux/pwd-vs-oldpwd-bash-environment-variables/">PWD vs OLDPWD – Bash environment variables – techPiezo</a>
</p>

<p class="callout" data-variant="tip">
    Avec le shell Fish, la commande <code>cdh</code> permet de parcourir l'historique des répertoires visités<br>
    Cf <a href="shell.php#fishshell_cmd_cdh">le chapitre dédié dans la page personnalisation du shell</a>
</p>



<?= writeHR() ?>



<h2>Recherche fichiers</h2>


<h3 id="grep">Grep : trouver avec le contenu des fichiers</h3>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
grep "<chaine>" <sources_sep_space>
grep -l "<chaine>" <file>
grep -rnC 3 "<chaine>" <dir>
# l = liste fichiers (sans ce paramètre on aura le nom de fichier et la ligne avec chaque match)
# r = recursive
# n = affiche le no de ligne
# i = not case sensitive
# C n = affiche n lignes avant et après l'occurrence
# c = compte le nb de lignes contenant au moins 1 match

grep -e "pattern1" -e "pattern2" <file>
grep -E "pattern1|pattern2" <file>
grep -E '1\.1\.1\.1|MxToolbox' <file>
# e = peut être utilisé plusieurs fois pour chercher plusieurs pattern. Le pattern peut commencer par un tiret. Le pattern sera au format Basic RegExp
# E = extended regexp

grep -v "<chaine>" <file>        # inverse le résultat, affiche les lignes ne contenant pas la chaine

grep -lirZ "<chaine>" <source> | xargs -0 -r mv --backup=numbered -t <dest>
# Déplace les fichiers trouvés
# Pour gérer les noms de fichiers avec espaces :
#    Z côté producteur (grep)
#    0 côté consommateur (xargs)
# Pour gérer les cas sans résultats : -r côté xargs, ainsi la commande ne sera pas lancée
# Pour gérer les fichiers de même noms : --backup=numbered => le fichier déjà présent sera renommé avec un incrément
BASH
);?></code></pre>

<div class="callout" data-variant="info">
    Références sur les regexp sur le site regular-expressions.info :
    <ul>
        <li><a href="https://www.regular-expressions.info/posix.html#bre">POSIX Basic Regular Expressions</a></li>
        <li><a href="https://www.regular-expressions.info/posix.html#ere">POSIX Extended Regular Expressions</a></li>
    </ul>
</div>

<div class="callout" data-variant="info">
    Références sur l'outil :
    <ul>
        <li><a href="https://en.wikipedia.org/wiki/Man_page">Manpage</a> chez Debian : <a href="https://manpages.debian.org/trixie/grep/grep.1.en.html">grep(1) — grep — Debian trixie — Debian Manpages</a>
        <li>Le toujours excellent Stéphane Robert a une page parfaite sur l'outil : <a href="https://blog.stephane-robert.info/docs/admin-serveurs/linux/grep/">Maîtriser Grep : Recherche Linux efficace</a>
    </ul>  
</div>

<p class="callout" data-variant="tip">
    <code>zgrep</code> : recherche dans les fichiers normaux mais aussi les archives gzip !<br>
    Les paramètres sont les mêmes. (sauf <code>-r</code> qui n'est pas supporté)
</p>


<h3 id="find">Find : trouver à partir de métadonnées</h3>

<p>Les options :</p>

<ul>
    <li><code>mtime</code> : modification en jour</li>
    <li><code>atime</code> : access en jour</li>
    <li><code>mmin</code> : modification en minutes</li>
    <li><code>amin</code> : access en minutes</li>
</ul>

<p>Valeur avec <code>+</code> pour &gt;, <code>-</code> pour &lt;, et rien pour valeur exacte.</p>

<p>Autres options :</p>
<ul>
    <li><code>maxdepth</code> : attention doit être précisé avant les paramètres de test (type, name, ...)</li>
    <li><code>type</code> : f pour fichier</li>
    <li><code>name</code></li>
    <li><code>iname</code> : idem que name mais case insensitive</li>
    <li><code>ls</code> : donne le même résultat que la commande ls (donc info de taille, date, droits, etc)</li>
    <li><code>exec</code> : lance une commande pour chaque fichier trouvé
</ul>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
find /my_directory -mtime -7  # modifiés il y a moins de 7 jours
find /my_directory -mtime +7  # modifiés il y a plus de 7 jours
find /my_directory -mtime 7   # modifiés il y a 7 jours

find /my_directory -name "<name>"
# bien utiliser des quotes surtout si on veut utiliser des joker : sans quote un * sera expand par le shell avant d'être envoyé à find

# Fichiers modifiés il y a plus de 183 jours
# le -exec pour déplacer chaque fichier trouvé dans un répertoire _archive
find . -maxdepth 1 -type f -mtime +183 -exec mv {} _archive/ \;
# Fin du exec par + au lieu de \; => on optimise le nombre de processus lancés, mais la commande doit se terminer par {}
find . -maxdepth 1 -type f -mtime +183 -exec mv -t _archive/ {} +

# Fichiers modifiés pendant les dernières 180min
# le -exec pour afficher les noms de fichiers contenant la chaine <string>
find /my_directory -mmin -180 -type f -exec grep -l '<string>' {} +
BASH
);?></code></pre>

<p class="callout" data-variant="info">
    Pour aller plus loin, le toujours excellent Stéphane Robert a une page parfaite sur l'outil : <a href="https://blog.stephane-robert.info/docs/admin-serveurs/linux/find/">Maîtriser Find : Recherche Linux efficace</a>
</p>



<?= writeHR() ?>



<h2>Disque et fichiers</h2>

<h3>Info fichiers</h3>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
stat <fichier> # infos dont le type (fichier, répertoire, symlink), les dates, ...
BASH
);?></code></pre>


<h3>Ménage disque</h3>

<h4>Espace occupé</h4>

<p>Espace disponible et occupé sur les différents points de montage :</p>

<pre><code class="bash">df -h
df -h /my_directory
</code></pre>

<p>Espace occupé dans les différents sous-répertoires, avec total :</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
du -sch *
du -sch dir1/ dir2/ dir3/
du -sch * --exclude=my_directory
BASH
);?></code></pre>

<p>Espace par sous répertoire éclaté, trié par ordre croissant :</p>

<pre><code class="bash">du -Sm | sort -n</code></pre>

<p class="callout" data-variant="tip">
    L'utilitaire TUI <a href="https://dev.yorhel.nl/ncdu">ncdu</a> est très pratique pour visualiser l'espace occupé dans une hiérarchie de répertoires.
</p>

<p>Stats sur les <a href="https://en.wikipedia.org/wiki/Inode">iNodes</a> :</p>

<pre><code class="bash">df -i</code></pre>

<h4 id="menage_suppr">Commandes de suppression</h4>

<p>Suppression de répertoire (paramètre <code>r</code>=récursif, <code>f</code>=force) :</p>

<pre><code class="bash">rm -rf /my_directory</code></pre>
    
<p>Tâches de nettoyage à effectuer régulièrement :</p>
    
<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
# 1️⃣ vérifier le volume de logs !
du -sh /var/log

# 2️⃣ Docker
docker system df             # regarder en particulier build cache
docker system prune          # ⚠️ attention va supprimer aussi les containers arrêtés !
docker builder prune --all   # juste le build cache
docker volume prune          # ⚠️ les volumes contiennent les données persistantes des containers

docker images -a             # ou docker image list, paramètre -a = ajoute les intermédiaires et dangling (pas taggée et pas utilisée par un container)
docker image prune -a

docker rmi <id_ou_tag>

# 3️⃣ apt (cf chapitre APT plus bas)
sudo apt autoremove --purge  # supprime les dépendances plus nécessaires
sudo apt autopurge           # identique au précédent
sudo apt autoclean           # supprime du cache /var/cache/apt/archives/ les .deb obsolètes
sudo apt clean               # supprime le contenu du cache
# on peut avoir par exemple sa partition /boot qui déborde suite à une maj de noyau

# 4️⃣ autre
rm -rf ~/.local/share/Trash/* # corbeille (Debian)
uv cache clean ; pip cache purge
BASH
);?></code></pre>


<div class="callout" data-variant="tip">
    <p>Si vous utilisez un IDE Jetbrains (PHPStorm, PyCharm, ...) alors allez voir dans <a href="https://www.jetbrains.com/toolbox-app/">Jetbrains Toolbox</a> : Menu → Paramètres → Outils</p>
    <p>Une question de la FAQ détaille tout ça : <a href="https://www.jetbrains.com/help/toolbox-app/frequently-asked-questions.html#way-to-reduce-disk-space-usage">Is there a way to reduce the Toolbox App’s disk space usage?</a></p>
</div>



<h3 id="archives">Archives</h3>

<h4 id="archives_creation">Création</h4>

<p>Création d'une archive gzip pour un fichier :</p>

<p class="callout" data-variant="warning">Par défaut la commande gzip va supprimer le fichier source en fin de traitement</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
gzip fichier_source.log # supprime fichier_source.log et génère fichier_source.log.gz
gzip -9 <fichier>
# 1..9 : niveau de compression, 9 pour le max, défaut 6
# v = verbose
# k = conserve le fichier source

gzip -r <dossier>   # compresse CHAQUE fichier de l'arborescence individuellement

cat data3673693003010299638.data.xml | gzip -9 > /tmp/grosxml.gz
gzip -9 < data3673693003010299638.data.xml > /tmp/grosxml.gz      # équivalent du précédent, sans cat. Attention ne conserve pas date/heure de la source !
gzip -9c data3673693003010299638.data.xml > /tmp/grosxml.gz       # équivalent mais avec paramètre c (envoi sur STDOUT), et on conserve date/heure source
mysqldump database_name | gzip -c > database_name.sql.gz
BASH
);?></code></pre>

<p>Création d'une archive tar compressée :</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
tar -czvf <dest>.tar.gz <source>
# c = create
# z = ajoute la compression gzip
# v = verbose
# f = utilise le fichier donné en paramètre
BASH
);?></code></pre>

<h4 id="archives_decompression">Décompression</h4>

<p>Pour un fichier zip :</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
unzip file.zip -d my_directory
BASH
);?></code></pre>

<p>Pour des <code>.gz</code> :</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
gzip -d file.gz
# d = extrait (identique à gunzip)
gunzip file.gz
gunzip -N <fichier>  # restaure la date/heure et nom stockés dans le .gz
gunzip *.gz
# k = conserver archive
# l = liste les données sur l'archive (tailles compressé/décompressé, taux compression, ...)
# lv = list verbose, des informations en plus
gunzip -r <dossier>   # décompresse récursivement tous les .gz contenus dans le dossier

find . -name "*.gz" -exec gunzip {} +
BASH
);?></code></pre>

<p>Extraction d'un <code>.tar.gz</code> :</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
tar -xvf <archive>
# x = extrait une archive
BASH
);?></code></pre>



<?= writeHR() ?>



<h2>Serveur</h2>

<h3 id="transferts">Transferts</h3>

<h4 id="scp">SCP</h4>

<p class="callout" data-variant="tip">
    Avant de se lancer dans la CLI, si la machine accepte le protocole on peut aussi tout simplement se connecter avec son gestionnaire de fichier préféré en utilisant une URL <a href="https://en.wikipedia.org/wiki/Files_transferred_over_shell_protocol">fish://</a>.<br>
    Cf <a href="gnome.php#dolphin">chapitre consacré à Dolphin dans la page Gnome</a>.
</p>

<p>L'utilitaire SCP permet de transférer des fichiers à une machine sur laquelle on a un accès SSH.</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
# ⬆️ Sens montant
scp /file/to/send username@remote:/where/to/put/remotely
scp -P 10022 <file> myuser@mymachine.fr:/tmp 
# -P : n° port si différent du 22 par défaut
# -r : récursif (permet de transférer des répertoires)
# -C : compression

# ⬇️ Sens descendant
scp username@remote:/file/to/receive /where/to/put/locally
scp username@remote_1:/file/to/get username@remote_2:/where/to/put
BASH
);?></code></pre>

<p class="callout" data-variant="tip">
    Si ses configurations de connexion SSH sont sauvegardées dans <code>~/.ssh/config</code>, on peut se connecter avec le nom de la configuration plutôt que l'url complète : <code>scp /file/to/send my_config:/where/to/put/remotely</code>
</p>

<p class="callout" data-variant="info">
    Une excellente référence sur SCP est présente sur le site de Stéphane Robert : <a href="https://blog.stephane-robert.info/docs/admin-serveurs/linux/scp/">SCP : transfert de fichiers sécurisé</a>
</p>

<h4 id="rsync">rsync</h4>

<p>De son côté rsync est un utilitaire de... synchronisation, comme son nom l'indique !</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
rsync -e "ssh -p 10022" -avnz <source> <dest>
# -e : remote shell program to use (permet de spécifier un port ssh différent)
# a = archive (récursif, liens, droits, dates, propriétaires, ...)
# v = verbose
# n = dry run
# z = compress
# i = itemize-changes (liste chg sur les fichiers)
# c = comparaison par checksum plutôt que taille+date
# --exclude /chemin/du/dossier/ (avec / relatif à source)
BASH
);?></code></pre>

<p class="callout" data-variant="info">
    Une excellente documentation de <code>rsync</code> est disponible sur ubuntu-fr : <a href="https://doc.ubuntu-fr.org/rsync">rsync [Wiki ubuntu-fr]</a>
</p>


<h3 id="daemon">Daemon</h3>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
sudo systemctl disable mariadb # arrête le démarrage automatique au boot de la machine
sudo systemctl stop mariadb apache2
sudo systemctl start mariadb apache2
sudo systemctl status mariadb apache2
BASH
);?></code></pre>


<h3 id="apt">APT</h3>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
apt update  # vérifie les maj disponibles sur les dépôts configurés
apt list --upgradable
apt upgrade # lance les maj disponibles

apt install needrestart # package très pratique pour être informé de la nécessité de reboot après maj
BASH
);?></code></pre>

<p class="callout" data-variant="tip">
    À voir aussi les commandes de nettoyage 🧹 dans le chapitre "<a href="#menage_suppr">Ménage disque</a>" ci-dessus.
</p>


<h3 id="ports">Ports ouverts</h3>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
netstat -tulpn             
# t = TCP
# u = UDP
# l = en écoute (listen)
# p = processus (sudo pour tout voir)
# n = numérique (pas de résolution de noms/ports)
# Attention : netstat est un outil ancien, plutôt utiliser ss ci-dessous (mêmes paramètres)

sudo ss -tulpn
sudo ss -tulpn 'sport = :8461'  # qui écoute sur le port 8461 (plus précis que " | grep 8461")

# Sortie : Local Address:Port   Peer Address:Port
#   127.0.0.1:8461   0.0.0.0:*
# local = adresse et port en écoute
# peer  = si 0.0.0.0:* alors on accepte n'importe quel client
BASH
);?></code></pre>



<?= writeHR() ?>



<h2 id="processus">Processus</h2>

<h3>Liste</h3>

<pre><code class="bash">ps aux
ps -fu my_user
ps -a
</code></pre>

<p>Les paramètres de <code>ps</code> :</p>

<ul>
    <li><code>aux</code> : tous les processus de tous les utilisateurs (attention pas de tiret !), attachés à un terminal ou non</li>
    <li><code>-u my_user</code> : les processus de my_user</li>
    <li><code>-f</code> : "full format listing"</li>
    <li><code>-a</code> : tous les processus attachés à un terminal (moins complet que aux !). Attention annule le filtre sur user !</li>
</ul>

<p>La liste des process par user peut être utile pour lister les cron toujours en cours !<br>
Pour éditer la crontab :</p>

<pre><code class="bash">crontab -e</code></pre>

<h3>Monitoring</h3>

<pre><code class="bash">htop # TUI de visualisation des processus et des ressources utilisées, avec tri, filtre, etc
htop -F borg # directement positionné sur un processus précis

sudo iotop # idem pour les I/O !
</code></pre>


<h3 id="cmd_chain">Enchaînement de commandes</h3>

<p>Particulièrement utile dans un Dockerfile ou pour une CI !</p>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
commande &                            # 😴 lance en arrière plan
commande1 & commande2 & commande3     # 🔃 lancement en parallèle
commande1 && commande2 && commande3   # 🛑 chaîne plusieurs commandes, arrêt si erreur
commande1 || commande2 || commande3   # 🥳 chaîne plusieurs commandes, arrêt si succès
commande1 ; commande2 ; commande3     # ⏩ chaîne quel que soit le code de retour

echo $?       # code retour dernière commande (BASH)
echo $status  # idem dans Fish
BASH
);?></code></pre>


<h3 id="kill">Terminer un processus</h3>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
pgrep my_processus      # retourne le PID depuis le nom de processus
pgrep -a my_processus   # donne la ligne de commande complète
pgrep -af my_processus  # matche sur la ligne de commande complète
kill <PID>              # envoie SIGTERM
kill -9 <PID>           # envoie SIGKILL (force l'arrêt)

pkill my_processus      # attention va tuer TOUS les processus qui matchent ce nom !
pkill -x my_processus   # force le match exact
# possible de passer -9 à pkill aussi
BASH
);?></code></pre>


<h3 id="processus-background">Processus en arrière plan</h3>

<p>Lors de l'exécution d'un programme long, on peut utiliser <kbd>Ctrl</kbd> + <kbd>Z</kbd> pour le suspendre (le met en pause et retourne au shell).</p>

<p>On pourra alors utiliser les commandes :</p>

<ul>
    <li><code>bg</code> : continuer le programme en arrière plan</li>
    <li><code>fg</code> : revenir dans le programme</li>
</ul>



<?= writeHR() ?>



<h2 id="dev">Développement</h2>

<h3 id="docker">Docker</h3>

<pre><code class="bash"><?echo htmlspecialchars(<<<'BASH'
docker logs -f <nom_container>
    
docker exec -ti <nom_container> bash
# t = allocate tty
# i = interactive

docker compose build       # construit uniquement les images
docker compose pull        # maj des images

docker compose up          # build (si nécessaire) + run images
docker compose up --build  # force le build
docker compose up -d       # d = detached
docker compose start       # démarrage des containers existants uniquement

docker compose ps          # état des services

docker compose stop        # arrêt SANS suppr containers
docker compose down        # arrêt AVEC suppr containers
docker compose rm          # suppr containers arrêtés
BASH
);?></code></pre>

<p class="callout" data-variant="warning">
    Bien faire attention entre les 2 commandes d'arrêt !<br> 
    <strong>stop</strong> = ⏸️ simple arrêt de service<br>
    <strong>down</strong> = 💥 détruit tout (containers, logs, réseaux) !
</p>

<h3 id="perf">Performances</h3>

<pre><code class="bash">time my_script.sh</code></pre>

<p class="callout" data-variant="tip">
    L'utilitaire <a href="https://github.com/sharkdp/hyperfine">hyperfine</a> permet de lancer plusieurs fois une commande et d'obtenir des statistiques sur les temps d'exécution.
</p>



<?= writeHR() ?>



<h2>Ressources</h2>

<dl>
    <dt><a href="https://manpages.debian.org/">index — Debian Manpages</a></dt>
    <dd>Les <a href="https://fr.wikipedia.org/wiki/Man_(Unix)">pages man</a> accessibles en ligne</dd>
    <dt><a href="https://tldr.sh/">tldr pages</a></dt>
    <dd>Un équivalent de man mais qui donne des exemples d'usage synthétiques plutôt que de la documentation détaillée</dd>
    <dt><a href="https://doc.ubuntu-fr.org/projets/ecole/scripting/initiation_au_shell">projets:ecole:scripting:initiation_au_shell [Wiki ubuntu-fr]</a></dt>
    <dd>Excellent guide d'apprentissage chez Ubuntu FR !</dd>
    <dt><a href="https://blog.stephane-robert.info/docs/admin-serveurs/linux/shells-linux/">C'est quoi un Shell ?</a></dt>
    <dd>Un autre guide sur le site du toujours excellent Stéphane Robert : de quoi apprendre toutes les bases !</dd>
    <dt><a href="https://github.com/phyver/GameShell?tab=readme-ov-file">phyver/GameShell: a game to learn (or teach) how to use standard commands in a Unix shell</a></dt>
    <dd>Un jeu pour apprendre à utiliser les commandes de base d'un shell Unix... à exécuter directement dans le terminal !</dd>
</dl>



<?= writeHR() ?>



<?
require_once($RelBasePath . 'communs/footer.inc.php');
?>



<hr class="sep sepfin">



</body>
</html>
<?php ob_end_flush(); ?>
