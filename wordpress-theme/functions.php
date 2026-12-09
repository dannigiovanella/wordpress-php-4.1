<?php

//Grundläggande inställningar för WordPress-temat

/*Skapar funktionen retroverse_setup för att hantera inställningar för temat
för att kunna fungera*/
function retroverse_setup()
{

    //Aktiverar WordPress hantering av webbplatsens titel i head
    //Gör att varje sida kan få egen titel
    add_theme_support('title-tag');

    //Aktiverar stöd för bilder till inlägg (Featured image)
    //Detta gör det möjligt att välja bild som kan visas i olika sidmallar
    add_theme_support('post-thumbnails');




    //Registrerar menyplatser som temat har
    //Dessa finns i array
    //Detta gör att menyer kan skapas och tilldelas dessa platser via admin i Wordpress
    //Menyer visas som Huvudmeny och Sidfotsmeny i WP
    register_nav_menus(array(

        //Huvudmenyn visas i webbplatsens header
        'main-menu' => 'Huvudmeny',

        //Footermenyn visas längst ned på webbplatsen. (bara 1 länk)
        'footer-menu' => 'Sidfotsmeny'

    ));

}

//after_setup_theme - Kör temats inställningar när WordPress startar upp temat
add_action('after_setup_theme', 'retroverse_setup');