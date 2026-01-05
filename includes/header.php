<?php
// Default language: French
$defaultLang = 'fr';

if (isset($_GET['lang']) && $_GET['lang'] == 'en') {
  $defaultLang = 'en';
}
?>

<!DOCTYPE html>
<html lang="<?php echo $defaultLang; ?>">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Hreflang tags -->
  <link rel="alternate" hreflang="fr" href="https://sabexedu.com/fr">
  <link rel="alternate" hreflang="en" href="https://sabexedu.com/en">
  <link rel="alternate" hreflang="x-default" href="https://sabexedu.com<?php echo ($defaultLang == 'fr') ? '/fr' : '/en'; ?>">

  <?php if ($defaultLang == 'fr') { ?>
    <meta name="title" content="SABEX | Study Abroad, Language Training & Student Support Experts" lang="fr">
    <meta name="description" content="SABEX provides expert consultancy for studying abroad, IELTS/TOEFL language training, accommodation, and international student support. Explore top destinations like the UK, Canada, Australia, Cyprus, and more." lang="fr">
    <meta name="keywords" content="study abroad, education consultant, IELTS, TOEFL, PTE, language courses, student accommodation, university admission, global education, SABEX" lang="fr">
  <?php } ?>

  <?php if ($defaultLang == 'en') { ?>
    <meta name="title" content="SABEX | Study Abroad, Language Training & Student Support Experts" lang="en">
    <meta name="description" content="SABEX provides expert consultancy for studying abroad, IELTS/TOEFL language training, accommodation, and international student support. Explore top destinations like the UK, Canada, Australia, Cyprus, and more." lang="en">
    <meta name="keywords" content="study abroad, education consultant, IELTS, TOEFL, PTE, language courses, student accommodation, university admission, global education, SABEX" lang="en">
  <?php } ?>

  <title>
    <?php
    echo ($defaultLang == 'fr') ?
      "SABEX | Study Abroad, Language Training & Student Support Experts" :
      "SABEX | Study Abroad, Language Training & Student Support Experts";
    ?>
  </title>


  <!-- Favicon -->
  <link rel="icon" type="image/png" href="assets/images/favicon/favicon.png" sizes="48x48" />
  <link rel="icon" type="image/svg+xml" href="assets/images/favicon/favicon.svg" />
  <link rel="shortcut icon" href="assets/images/favicon/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicon/apple-touch-icon.png" />
  <link rel="manifest" href="assets/images/favicon/site.webmanifest" />

  <!-- Fonts -->
  <link rel="stylesheet" href="assets/fonts/roboto-fonts.css">
  <link rel="stylesheet" href="assets/fonts/monserrat-fonts.css">
  <link rel="stylesheet" href="assets/fonts/poppins-fonts.css">
  <link rel="stylesheet" href="assets/fonts/ninito-fonts.css">

  <!-- Styles -->
  <link rel="stylesheet" type="text/css" href="assets/css/main-css.css">
  <link rel="stylesheet" href="assets/css/css.css">

  <!-- Icons -->

  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" type="text/css" rel="stylesheet">
  <!-- <link href="./assets/css/bootstrap-icons.css" type="text/css" rel="stylesheet"> -->
</head>