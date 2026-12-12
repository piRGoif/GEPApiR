<?php
/*******************************************************************************
Entête commun pages
*******************************************************************************/
?>



<script src="<?= $RelBasePath ?>communs/tools?v<?=GepapirChangelog::getCurrentVersion()?>"></script>
<script>
<?php // Utilisation onDomReady https://github.com/tubalmartin/ondomready ?>
onDomReady(writeCSSRespImg);
onDomReady(addPermalinkToHeadings);
</script>


<?php
if (isset($date_maj)) {
    //@link https://developers.google.com/search/docs/appearance/publication-dates?hl=fr
    echo <<<HTML
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Article",
      "headline": "{$title}",
      "datePublished": "{$date_creation}",
      "dateModified": "{$date_maj}"
    }
    </script>
HTML;
// DO NOT change above line indentation : otherwise it will cause a Parse Error
}
?>


</head>

<body>



<?php
require_once($RelBasePath . 'communs/menu.inc.php');
?>
