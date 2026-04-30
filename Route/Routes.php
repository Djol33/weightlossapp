<?php


use Controller\AddFood;
use Controller\AddFoodPOST;
use Controller\DailyCaloriesIntake;
use Controller\Diet;
use Controller\FoodList;
use Controller\LoginGET;
use Controller\LoginPOST;
use Controller\MailVerify;
use Controller\RegisterGET;
use Controller\RegisterPOST;
use Controller\TDEE;
use Controller\test;
use Controller\DietData;
use Controller\StartDiet;
use Controller\StopDiet;
use Controller\Graph;
use Route\Route;
use Controller\Profile;
use Controller\UpdateWeight;
use Controller\WeeklyCalorie;
use Controller\AddImageGalery;
use Controller\AdminMainCarouselGET;
use Controller\LogOut;
use Controller\Home;
use Controller\AdminMainCarouselPOST;
use Controller\DodajRecept;
use Controller\DodajReceptPOST;
use Controller\GetRecepie;
use Controller\Header;
use Controller\EditRecipie;
use Controller\UpdateGeneralDataRecipie;
use Controller\DeleteIngredient;
use Controller\AddIngredientRecipie;
use Controller\UpdateRecipieImage;
use Controller\DeleteRecipie;
use Controller\AllRecipe;
use Controller\AllRecipePage;
use Controller\DeleteDiet;
use Controller\DeleteDietField;
use Controller\ControllerDietAddField;
use Controller\EditDietData;
use Controller\EditDietPost;
use Controller\AddDiet;
use Controller\AddDietPost;
use Controller\Admin;
use Controller\DeleteMeal;
use Controller\AdminDeleteCarousel;
use Controller\AdminInsertRowHeader;
use Controller\AdminHeader;
use Controller\AdminVisits;
use Controller\AdminRemoveHeader;
use Controller\EditHeader;
use Controller\EditHeaderPost;
use Controller\AdminGetActiveUsers;
use Controller\AdminRemoveUsers;
use Controller\AdminAddUsers;
use Controller\AdminUserAd;
use Controller\ShowFoodList;
use Controller\DeleteFood;
use Controller\DodajNamirnicu;
use Controller\AdminDietList;
Route::set("AdminDietList", "GET",[2], function (){

    AdminDietList::Exec();
});

Route::set("DodajNamirnicu", "POST",[2], function (){

    DodajNamirnicu::Exec();
});

Route::set("DeleteFood", "POST",[2], function (){

    DeleteFood::Exec();
});

Route::set("ShowFoodList", "GET",[2], function (){

    ShowFoodList::Exec();
});
Route::set("AdminAddUsers", "POST",[2], function (){

    AdminUserAd::Exec();
});
Route::set("AdminAddUsers", "GET",[2], function (){

    AdminAddUsers::Exec();
});

Route::set("AdminRemoveUsers", "POST",[2], function (){

    AdminRemoveUsers::Exec();
});
Route::set("AdminGetActiveUsers", "GET",[2], function (){

    AdminGetActiveUsers::Exec();
});
Route::set("AdminEditRowHeader", "POST",[2], function (){

    EditHeaderPost::Exec();
});

Route::set("AdminEditRowHeader", "GET",[2], function (){

    EditHeader::Exec();
});


Route::set("AdminInserRowHeader", "POST",[2], function (){

    AdminInsertRowHeader::Exec();
});
Route::set("adminheader", "GET",[2], function (){

    AdminHeader::Exec();
});

Route::set("admin_carousel", "POST",[2], function (){

    AdminDeleteCarousel::Exec();
});

Route::set("admin_carousel", "GET",[2], function (){

    AdminMainCarouselGET::Exec();
});
Route::set("deleteMeal", "POST",[1,2], function (){

    DeleteMeal::Exec();
});

Route::set("admin", "GET",[2], function (){

    Admin::Exec();
});
Route::set("addNewDiet", "POST",[2], function (){

    AddDietPost::Exec();
});
Route::set("addDiet", "GET",[2], function (){

    AddDiet::Exec();
});

Route::set("editDiet", "POST",[2], function (){

    EditDietPost::Exec();
});

Route::set("editujDijetu", "GET",[2], function (){

    EditDietData::Exec();
});

Route::set("addFieldDiet", "POST",[2], function (){

    ControllerDietAddField::Exec();
});
Route::set("obrisidijetapolje", "POST",[2], function (){

    DeleteDietField::Exec();
});
Route::set("obrisidijetu", "POST",[2], function (){

    DeleteDiet::Exec();
});

Route::set("svirecepti", "GET",["undefined", 1,2], function (){

    AllRecipePage::Exec();


});
Route::set("svireceptijson", "GET",["undefined", 1,2], function (){

    AllRecipe::Exec();


});
Route::set("delrec", "POST",[1,2], function (){

    DeleteRecipie::Exec();


});

Route::set("updateRecipieImage", "POST",[1,2], function (){

    UpdateRecipieImage::Exec();


});


Route::set("addingred", "POST",[1,2], function (){

    AddIngredientRecipie::Exec();


});

Route::set("deleteIngredient", "POST",[1,2], function (){

    DeleteIngredient::Exec();


});


Route::set("updategeneraldatarecepie", "POST",[1,2], function (){

    UpdateGeneralDataRecipie::Exec();


});

Route::set("edit_recipie", "GET",[1,2], function (){

    EditRecipie::Exec();


});


Route::set("header", "GET",["undefined",1,2], function (){

    Header::Exec();


});
Route::set("dodajrecept", "POST",[1,2], function (){
    DodajReceptPOST::Exec();


});
Route::set("recept", "GET",["undefined",1,2], function (){

    GetRecepie::Exec();


});

Route::set("dodajrecept", "GET",[1,2], function (){
    DodajRecept::Exec();


});
Route::set("logout","GET",[1,2], function(){
    LogOut::Exec();
});

Route::set("AdminMainCarousel", "GET",[2], function (){
    AdminMainCarouselGET::Exec();


});
Route::set("AdminMainCarousel", "POST",[2], function (){
    AdminMainCarouselPOST::Exec();


});


Route::set("home", "GET",[1,2,"undefined"], function (){
    Home::Exec();


});
Route::set("weeklyKcal", "GET",[1,2], function (){
    WeeklyCalorie::Exec();


});
Route::set("dijete", "GET",[], function (){
    DietData::Exec();


});
Route::set("a", "GET", [1,2],function (){
    echo "<form action='test' method='post' enctype='multipart/form-data'>
            <input type='file' name='images[]' id='images' multiple/>
            <input type='submit'/>
        </form>
";
});
Route::set("register", "GET", ["undefined"],function (){
    RegisterGET::Exec();
});
Route::set("register", "POST", ["undefined"],function (){
    RegisterPOST::Exec();
});

Route::set("verify", "GET",["undefined"], function (){
    MailVerify::Exec();
});

Route::set("login", "GET",["undefined"], function (){
    LoginGET::Exec();
});



Route::set("login", "POST",["undefined"], function (){
    LoginPOST::Exec();
});


Route::set("test", "POST",[1], function (){
    AddImageGalery::Exec();
});



Route::set("TDEE", "GET",[1,2], function (){
    TDEE::Exec();
});


Route::set("lista_namirnica", "GET",[1,2], function (){
    FoodList::Exec();
});

Route::set("unos_obroka", "GET",[1,2], function (){
    AddFood::Exec();
});

Route::set("unos_obroka", "POST",[1,2], function (){
    AddFoodPOST::Exec();
});

Route::set("broj_kalorija", "GET",[1,2], function (){
    DailyCaloriesIntake::Exec();
});



Route::set("dijeta", "GET",[1,2], function (){
    $dijeta =  new Diet();
    $dijeta->ShowData();
});

Route::set("dijeta_podaci", "GET",[1,2], function (){
    DietData::Exec();
});


Route::set("zapocni_dijetu", "POST",[1,2], function (){
    StartDiet::Exec();
});

Route::set("obustavi_dijetu", "POST",[1,2], function (){
    StopDiet::Exec();
});



Route::set("graph", "GET",[1, 2], function (){
    Graph::Exec();
});



Route::set("profile", "GET",[1,2], function (){
    Profile::Exec();
});


Route::set("updateWeight", "POST",[1,2], function (){
    UpdateWeight::Exec();
});




Route::set("last", "GET",[], function (){
    echo "No page";
});


