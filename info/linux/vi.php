<?php ob_start('ob_gzhandler');
$date_creation = "02/12/2026";
$date_maj = "03/12/2026";

// NAVIGATION
$RelBasePath = "../../";
$title = "VI - Linux - Informatique [GEPApiR]";

require_once($RelBasePath . 'communs/header1.inc.php');
require_once($RelBasePath . 'communs/highlight.inc.php');
require_once($RelBasePath . 'communs/toc/toc-js.inc.html');
require_once($RelBasePath . 'communs/header2.inc.php');
?>

<h1>
    <?php
    require_once('../info_h1.inc');
    ?><br>
    Linux - VI
</h1>



<?php
require_once($RelBasePath . 'communs/dates.inc.php');
?>



<?php
require_once($RelBasePath . 'communs/toc/toc-html.inc.html');
?>



<?= writeHR() ?>



<h2 id="impl">VI, VIM, Neovim ?</h2>

<p>Formé à VI pendant les études, je l'ai utilisé pendant des années (décennies ?). Mais en fait, j'ai fini par me poser la question d'utiliser d'autres éditeurs dont j'entendais les noms de plus en plus.</p>

<p>Pour faire simple : </p>

<dl>
    <dt><a href="https://fr.wikipedia.org/wiki/Vi">VI</a></dt>
    <dd>L'ancêtre, apparu en 1976 (!!)</dd>
    <dt><a href="https://fr.wikipedia.org/wiki/Vim">VIM</a></dt>
    <dd>Clone apparu en 1991. Apporte principalement la coloration syntaxique et l'indentation automatique !<br>
    Pour plus de détails sur les différences, voir <a href="https://doc.fedora-fr.org/wiki/Diff%C3%A9rences_entre_vi_et_vim">Différences entre vi et vim — Documentation Fedora-Fr</a></dd>
    <dt><a href="https://fr.wikipedia.org/wiki/Neovim">Neovim</a></dt>
    <dd>Le plus jeune (le site officiel a un tld en .io même ! :o) ), ce clone est apparu en 2014.<br>
    La documentation du logiciel détaille les différences avec VIM : <a href="https://neovim.io/doc/user/vim_diff.html">Vim_diff - Neovim docs</a></dd>
</dl>

<p class="callout" data-variant="note">
    Sur mon poste de travail j'utilise majoritairement des éditeurs ou IDE graphiques, et sur tous les serveurs que j'utilise VIM est présent a contrario de Neovim : c'est donc lui que j'utilise maintenant !
</p>

<p class="callout" data-variant="info">
    Une bonne référence sur VIM est présente sur le site de Stéphane Robert : <a href="https://blog.stephane-robert.info/docs/admin-serveurs/linux/exploiter/editeurs/vim/">Vim pour l'administration (certif)</a>
</p>



<?= writeHR() ?>



<h2 id="vi-commands">Commandes</h2>

<ul>
    <li><strong>Navigation</strong>
        <ul>
            <li><kbd>g</kbd><kbd>g</kbd> goto beginning of file</li>
            <li><kbd>G</kbd> goto end of file</li>
            <li><kbd>:</kbd><kbd>1</kbd><kbd>2</kbd> goto line 12</li>
        </ul>
    </li>
    <li><strong>Recherche</strong>
        <ul>
            <li><kbd>/</kbd> search forward</li>
            <li><kbd>?</kbd> search backward</li>
            <li><kbd>n</kbd> search next</li>
            <li><kbd>N</kbd> search previous</li>
        </ul>
    </li>
    <li><strong>Copier / coller</strong>
        <ul>
            <li><kbd>y</kbd><kbd>y</kbd> ou <kbd>Y</kbd> yank line (copy)</li>
            <li><kbd>3</kbd><kbd>y</kbd><kbd>y</kbd> copie 3 lignes (courante + les 2 suivantes)</li>
            <li><kbd>d</kbd><kbd>d</kbd> couper la ligne courante (idem que la copie, ajouter un chiffre pour indiquer un nombre de lignes)</li>
            <li><kbd>p</kbd> paste after</li>
            <li><kbd>P</kbd> paste before</li>
            <li><kbd>Y</kbd><kbd>P</kbd> / <kbd>Y</kbd><kbd>p</kbd> / <kbd>y</kbd><kbd>y</kbd><kbd>p</kbd> copy and paste line</li>
            <li><kbd>Maj</kbd> + Clic : sélectionner à la souris</li>
            <li><kbd>Ctrl</kbd> + <kbd>Maj</kbd> + Clic : sélection rectangulaire </li>
            <li>Autoriser le copier/coller et la sélection à la souris, en mode commande : <code>:set mouse=r</code></li>
        </ul>
    </li>
    <li><strong>Divers</strong>
        <ul>
            <li><kbd>:</kbd><kbd>e</kbd> reload file, <kbd>:</kbd><kbd>e</kbd><kbd>!</kbd> pour forcer s'il y a des modifications non sauvegardées</li>
            <li>Afficher les n° de ligne, en mode commande : <code>:set number</code>, et désactiver avec <code>:set nonumber</code></li>
        </ul>
    </li>
</ul>

<div class="callout" data-variant="note">
    Il existe même des easter eggs dans VIM :
    <ul>
        <li><code>:help 42</code></li>
        <li><code>:Ni!</code></li>
        <li><code>:help bar</code></li>
    </ul>
    Découverts grâce à ce chouette billet sur Les Joies du Code : <a href="https://lesjoiesducode.fr/easter-eggs-programmation-histoire">Les meilleurs easter eggs cachés dans vos langages et outils de développeurs</a>
</div>



<?= writeHR() ?>



<h2 id="vimdiff">Comparer 2 fichiers avec <code>vimdiff</code></h2>

<p>Très pratique en particulier sur un serveur ! L'usage est ultra simple :</p>

<pre><code class="bash">vimdiff fichier1.txt fichier2.txt</code></pre>

<p>Avec <code>fichier1</code> affiché à gauche et <code>fichier2</code> à droite. Les commandes VIM classiques sont alors utilisables.</p>



<?= writeHR() ?>



<?php
require_once($RelBasePath . 'communs/footer.inc.php');
?>



<hr class="sep sepfin">



</body>
</html>
<?php ob_end_flush(); ?>
