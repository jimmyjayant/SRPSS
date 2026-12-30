<?php

declare(strict_types=1);

// Include the composer autoloader file
require_once dirname(__DIR__, 2) . '/vendor/autoload.php';

// Include composer packages
use GuzzleHttp\Psr7\ServerRequest;
use League\Route\Router;
use HttpSoft\Emitter\SapiEmitter;

// Import namespaces
use App\Controllers\HomeController;
use App\Controllers\RegisterController;
use App\Controllers\LoginController;
use App\Controllers\LogoutController;
use App\Controllers\ResearchSitesController;
use App\Controllers\ViewController;
use App\Controllers\MagazinesController;
use App\Controllers\NewspapersController;
use App\Controllers\ConferencesController;
use App\Controllers\ChannelController;
use App\Controllers\ChangePasswordController;
use App\Controllers\ScientistController;
use App\Controllers\MoviesController;
use App\Controllers\AwardsController;
use App\Controllers\ObservatoriesController;
use App\Controllers\ScienceExhibitionController;
use App\Controllers\ScienceFairController;
use App\Controllers\AstronomyController;
use App\Controllers\StarPartyController;
use App\Controllers\WorldController;
use App\Controllers\FeedbackController;
use App\Controllers\SiteMapController;
use App\Controllers\TeleScopeMakingController;
use App\Controllers\AstrophotographyController;
use App\Controllers\CultureController;
use App\Controllers\ChatController;
use App\Controllers\SubmitController;
use App\Controllers\AdminController;
use App\Controllers\DashboardController;




use App\Controllers\Countries\A\AfghanistanController;
use App\Controllers\Countries\A\AlbaniaController;
use App\Controllers\Countries\A\AlgeriaController;
use App\Controllers\Countries\A\AndorraController;
use App\Controllers\Countries\A\AngolaController;
use App\Controllers\Countries\A\AntiguaController;
use App\Controllers\Countries\A\ArgentinaController;
use App\Controllers\Countries\A\ArmeniaController;
use App\Controllers\Countries\A\AustraliaController;
use App\Controllers\Countries\A\AustriaController;
use App\Controllers\Countries\A\AzerbaijanController;

use App\Controllers\Countries\B\BahamasController;
use App\Controllers\Countries\B\BahrainController;
use App\Controllers\Countries\B\BangladeshController;
use App\Controllers\Countries\B\BarbadosController;
use App\Controllers\Countries\B\BelarusController;
use App\Controllers\Countries\B\BelgiumController;
use App\Controllers\Countries\B\BelizeController;
use App\Controllers\Countries\B\BeninController;
use App\Controllers\Countries\B\BhutanController;
use App\Controllers\Countries\B\BoliviaController;
use App\Controllers\Countries\B\BosniaController;
use App\Controllers\Countries\B\BotswanaController;
use App\Controllers\Countries\B\BrazilController;
use App\Controllers\Countries\B\BruneiController;
use App\Controllers\Countries\B\BulgariaController;
use App\Controllers\Countries\B\BurkinaController;
use App\Controllers\Countries\B\BurundiController;

use App\Controllers\Countries\C\CaboController;
use App\Controllers\Countries\C\CambodiaController;
use App\Controllers\Countries\C\CameroonController;
use App\Controllers\Countries\C\CanadaController;
use App\Controllers\Countries\C\CentralAfricaController;
use App\Controllers\Countries\C\ChadController;
use App\Controllers\Countries\C\ChileController;
use App\Controllers\Countries\C\ChinaController;
use App\Controllers\Countries\C\ColombiaController;
use App\Controllers\Countries\C\ComorosController;
use App\Controllers\Countries\C\CongoBrazzavilleController;
use App\Controllers\Countries\C\CongoKinshasaController;
use App\Controllers\Countries\C\CostaRicaController;
use App\Controllers\Countries\C\CroatiaController;
use App\Controllers\Countries\C\CubaController;
use App\Controllers\Countries\C\CyprusController;
use App\Controllers\Countries\C\CzechiaController;




use App\Controllers\Countries\D\DenmarkController;
use App\Controllers\Countries\D\DjinoutiController;
use App\Controllers\Countries\D\DominicaController;
use App\Controllers\Countries\D\DominicanRepublicController;




use App\Controllers\Countries\E\EcuadorController;
use App\Controllers\Countries\E\EgyptController;
use App\Controllers\Countries\E\ElSalvadorController;
use App\Controllers\Countries\E\EquatorialGuineaController;
use App\Controllers\Countries\E\EritreaController;
use App\Controllers\Countries\E\EstoniaController;
use App\Controllers\Countries\E\EswatiniController;
use App\Controllers\Countries\E\EthiopiaController;




use App\Controllers\Countries\F\FijiController;
use App\Controllers\Countries\F\FinlandController;
use App\Controllers\Countries\F\FranceController;




use App\Controllers\Countries\G\GabonController;
use App\Controllers\Countries\G\GambiaController;
use App\Controllers\Countries\G\GeorgiaController;
use App\Controllers\Countries\G\GermanyController;
use App\Controllers\Countries\G\GhanaController;
use App\Controllers\Countries\G\GreeceController;
use App\Controllers\Countries\G\GrenadaController;
use App\Controllers\Countries\G\GuatemalaController;
use App\Controllers\Countries\G\GuineaController;
use App\Controllers\Countries\G\GuineaBissauController;
use App\Controllers\Countries\G\GuyanaController;



use App\Controllers\Countries\H\HaitiController;
use App\Controllers\Countries\H\HondurasController;
use App\Controllers\Countries\H\HungaryController;


use App\Controllers\Countries\I\IcelandController;
use App\Controllers\Countries\I\IndiaController;
use App\Controllers\Countries\I\IndonesiaController;
use App\Controllers\Countries\I\IranController;
use App\Controllers\Countries\I\IraqController;
use App\Controllers\Countries\I\IrelandController;
use App\Controllers\Countries\I\IsraelController;
use App\Controllers\Countries\I\ItalyController;


use App\Controllers\Countries\J\JamaicaController;
use App\Controllers\Countries\J\JapanController;
use App\Controllers\Countries\J\JordanController;



use App\Controllers\Countries\K\KazakhstanController;
use App\Controllers\Countries\K\KenyaController;
use App\Controllers\Countries\K\KiribatiController;
use App\Controllers\Countries\K\NorthKoreaController;
use App\Controllers\Countries\K\SouthKoreaController;
use App\Controllers\Countries\K\KuwaitController;
use App\Controllers\Countries\K\KyrgyzstanController;












// Include the session file
require_once dirname(__DIR__) . '/Views/sessionstart.php';

// Creating the Request object
$request = ServerRequest::fromGlobals();


// Create router instance
$router = new Router;


// Defining Routes

// GET Routes

// Homepage
$router->get("/", [HomeController::class, 'index']);

// Register Page
$router->get('/register', [RegisterController::class, "index"]);

// Login Page
$router->get("/login", [LoginController::class, "index"]);

// Logout Page
$router->get("/logout", [LogoutController::class, "index"]);

// Researchsites Page
$router->get("/researchsites", [ResearchSitesController::class, "index"]);

// View Page
$router->get("/view", [ViewController::class, "index"]);

// Magazines Page
$router->get("/magazines", [MagazinesController::class, "index"]);

// Newspapers Page
$router->get("/newspapers", [NewspapersController::class, "index"]);

// Conferences Page
$router->get("/conferences", [ConferencesController::class, "index"]);

// Channel Page
$router->get("/channel", [ChannelController::class, "index"]);

// ChangePassword Page
$router->get("/changepassword", [ChangePasswordController::class, "index"]);

// Scientist Page
$router->get("/scientist", [ScientistController::class, "index"]);

// Movies Page
$router->get("/movies", [MoviesController::class, "index"]);

// Awards Page
$router->get("/awards", [AwardsController::class, "index"]);

// Observatories Page
$router->get("/observatories", [ObservatoriesController::class, "index"]);

// Science Exhibition Page
$router->get("/scienceexhibition", [ScienceExhibitionController::class, "index"]);

// Science Fair Page
$router->get("/sciencefair", [ScienceFairController::class, "index"]);

// Astronomy Page
$router->get("/astronomy", [AstronomyController::class, "index"]);

// Star Party Page
$router->get("/starparty", [StarPartyController::class, "index"]);

// World Page
$router->get("/world", [WorldController::class, "index"]);

// Feedback Page
$router->get("/feedback", [FeedbackController::class, "index"]);

// SiteMap Page
$router->get("/sitemap", [SiteMapController::class, "index"]);

// Telescope Making Page
$router->get('/telescopemaking', [TeleScopeMakingController::class, "index"]);

// Astrophotography Page
$router->get("/astrophotography", [AstrophotographyController::class, "index"]);

// Culture Page
$router->get("/culture", [CultureController::class, "index"]);

// Chat Page
$router->get("/chat", [ChatController::class, "index"]);

// Submit Page
$router->get("/submit", [SubmitController::class, "index"]);

// Admin Page
$router->get("/admin", [AdminController::class, "index"]);

// Dashboard Page
$router->get("/dashboard", [DashboardController::class, "index"]);

// Countries Routes

// Afghanistan Page
$router->get("/afghanistan", [AfghanistanController::class, "index"]);

// Albania Page
$router->get("/albania", [AlbaniaController::class, "index"]);

// Algeria Page
$router->get("/algeria", [AlgeriaController::class, "index"]);

// Andorra Page
$router->get("/andorra", [AndorraController::class, "index"]);

// Angola Page
$router->get("/angola", [AngolaController::class, "index"]);

// Antigua and Barbuda
$router->get("/antigua_and_barbuda", [AntiguaController::class, "index"]);

// Argentina Page
$router->get("/argentina", [ArgentinaController::class, "index"]);

// Armenia Page
$router->get("/armenia", [ArmeniaController::class, "index"]);

// Australia Page
$router->get("/australia", [AustraliaController::class, "index"]);

// Austria Page
$router->get("/austria", [AustriaController::class, "index"]);

// Azerbaijan Page
$router->get("/azerbaijan", [AzerbaijanController::class, "index"]);





// Bahamas Page
$router->get("/bahamas", [BahamasController::class, "index"]);

// Bahrain Page
$router->get("/bahrain", [BahrainController::class, "index"]);

// Bangladesh Page
$router->get("/bangladesh", [BangladeshController::class, "index"]);

// Barbados Page
$router->get("/barbados", [BarbadosController::class, "index"]);

// Belarus Page
$router->get("/belarus", [BelarusController::class, "index"]);

// Belgium Page
$router->get("/belgium", [BelgiumController::class, "index"]);

// Belize Page
$router->get("/belize", [BelizeController::class, "index"]);

// Benin Page
$router->get("/benin", [BeninController::class, "index"]);

// Bhutan Page
$router->get("/bhutan", [BhutanController::class, "index"]);

// Bolivia Page
$router->get("/bolivia", [BoliviaController::class, "index"]);

// Bosnia Page
$router->get("/bosnia", [BosniaController::class, "index"]);

// Botswana Page
$router->get("/botswana", [BotswanaController::class, "index"]);

// Brazil Page
$router->get("/brazil", [BrazilController::class, "index"]);

// Brunei Page
$router->get("/brunei", [BruneiController::class, "index"]);

// Bulgaria Page
$router->get("/bulgaria", [BulgariaController::class, "index"]);

// Burkina Page
$router->get("/burkina", [BurkinaController::class, "index"]);

// Burundi Page
$router->get("/burundi", [BurundiController::class, "index"]);




// Cabo Page
$router->get("/cabo", [CaboController::class, "index"]);

// cambodia Page
$router->get("/cambodia", [CambodiaController::class, "index"]);

// Cameroon Page
$router->get("/cameroon", [CameroonController::class, "index"]);

// Canada Page
$router->get("/canada", [CanadaController::class, "index"]);

// Central African Republic Page
$router->get("/centralafrica", [CentralAfricaController::class, "index"]);

// Chad Page
$router->get("/chad", [ChadController::class, "index"]);

// Chile Page
$router->get("/chile", [ChileController::class, "index"]);

// China Page
$router->get("/china", [ChinaController::class, "index"]);

// Colombia Page
$router->get("/colombia", [ColombiaController::class, "index"]);

// Comoros Page
$router->get("/comoros", [ComorosController::class, "index"]);

// Congo Brazzaville Page
$router->get("/congobrazzaville", [CongoBrazzavilleController::class, "index"]);

// Congo Kinshasa Page
$router->get("/congokinshasa", [CongoKinshasaController::class, "index"]);

// Costa Rica Page
$router->get("/costarica", [CostaRicaController::class, "index"]);

// Croatia Page
$router->get("/croatia", [CroatiaController::class, "index"]);

// Cuba Page
$router->get("/cuba", [CubaController::class, "index"]);

// Cyprus Page
$router->get("/cyprus", [CyprusController::class, "index"]);

// Czechia Page
$router->get("/czechia", [CzechiaController::class, "index"]);








// Denmark Page
$router->get("/denmark", [DenmarkController::class, "index"]);

// Djinouti Page
$router->get("/djinouti", [DjinoutiController::class, "index"]);

// Dominica Page
$router->get("/dominica", [DominicaController::class, "index"]);

// Dominican Republic Page
$router->get("/dominicanrepublic", [DominicanRepublicController::class, "index"]);



// Ecuador Page
$router->get("/ecuador", [EcuadorController::class, "index"]);

// Egypt Page
$router->get("/egypt", [EgyptController::class, "index"]);

// El Salvador Page
$router->get("/elsalvador", [ElSalvadorController::class, "index"]);

// Equatorial Guinea Page
$router->get("/equatorialguinea", [EquatorialGuineaController::class, "index"]);

// Eritrea Page
$router->get("/eritrea", [EritreaController::class, "index"]);

// Estonia Page
$router->get("/estonia", [EstoniaController::class, "index"]);

// Eswatini Page
$router->get("/eswatini", [EswatiniController::class, "index"]);

// Ethiopia Page
$router->get("/ethiopia", [EthiopiaController::class, "index"]);



// fiji Page
$router->get("/fiji", [FijiController::class, "index"]);

// finland Page
$router->get("/finland", [FinlandController::class, "index"]);

// france Page
$router->get("/france", [FranceController::class, "index"]);




// Gabon Page
$router->get("/gabon", [GabonController::class, "index"]);

// Gambia Page
$router->get("/gambia", [GambiaController::class, "index"]);

// Georgia Page
$router->get("/georgia", [GeorgiaController::class, "index"]);

// germany Page
$router->get("/germany", [GermanyController::class, "index"]);

// Ghana Page
$router->get("/ghana", [GhanaController::class, "index"]);

// Greece Page
$router->get("/greece", [GreeceController::class, "index"]);

// Grenada Page
$router->get("/grenada", [GrenadaController::class, "index"]);

// Guatemala Page
$router->get("/guatemala", [GuatemalaController::class, "index"]);

// Guinea Page
$router->get("/guinea", [GuineaController::class, "index"]);

// Guinea Bissau Page
$router->get("/guineabissau", [GuineaBissauController::class, "index"]);

// Guyana Page
$router->get("/guyana", [GuyanaController::class, "index"]);








// Haiti Page
$router->get("/haiti", [HaitiController::class, "index"]);

// Honduras Page
$router->get("/honduras", [HondurasController::class, "index"]);

// Hungary Page
$router->get("/hungary", [HungaryController::class, "index"]);



// Iceland Page
$router->get("/iceland", [IcelandController::class, "index"]);

// India Page
$router->get("/india", [IndiaController::class, "index"]);

// Indonesia Page
$router->get("/indonesia", [IndonesiaController::class, "index"]);

// Iran Page
$router->get("/iran", [IranController::class, "index"]);

// Iraq Page
$router->get("/iraq", [IraqController::class, "index"]);

// Ireland Page
$router->get("/ireland", [IrelandController::class, "index"]);

// Israel Page
$router->get("/israel", [IsraelController::class, "index"]);

// Italy Page
$router->get("/italy", [ItalyController::class, "index"]);




// Jamaica Page
$router->get("/jamaica", [JamaicaController::class, "index"]);

// Japan Page
$router->get("/japan", [JapanController::class, "index"]);

// Jordan Page
$router->get("/jordan", [JordanController::class, "index"]);





// Kazakhstan Page
$router->get("/kazakhstan", [KazakhstanController::class, "index"]);

// Kenya Page
$router->get("/kenya", [KenyaController::class, "index"]);

// Kiribati Page
$router->get("/kiribati", [KiribatiController::class, 'index']);

// North Korea Page
$router->get("/northkorea", [NorthKoreaController::class, "index"]);

// South Korea Page
$router->get("/southkorea", [SouthKoreaController::class, "index"]);

// Kuwait Page
$router->get("/kuwait", [KuwaitController::class, "index"]);

// Kyrgyzstan Page
$router->get("/kyrgyzstan", [KyrgyzstanController::class, "index"]);





// Laos Page
$router->get("/laos", [LaosController::class, "index"]);

// 






/*
switch($page)
{      
    case 'laos':
        require dirname(__DIR__) . '/Views/countries/laos.php';
        break;

    case 'latvia':
        require dirname(__DIR__) . '/Views/countries/latvia.php';
        break;
    
    case 'lebanon':
        require dirname(__DIR__) . '/Views/countries/lebanon.php';
        break;

    case 'lesotho':
        require dirname(__DIR__) . '/Views/countries/lesotho.php';
        break;

    case 'liberia':
        require dirname(__DIR__) . '/Views/countries/liberia.php';
        break;

    case 'libya':
        require dirname(__DIR__) . '/Views/countries/libya.php';
        break;

    case 'liechtenstein':
        require dirname(__DIR__) . '/Views/countries/liechtenstein.php';
        break;

    case 'lithuania':
        require dirname(__DIR__) . '/Views/countries/lithuania.php';
        break;

    case 'luxembourg':
        require dirname(__DIR__) . '/Views/countries/luxembourg.php';
        break;

    case 'madagascar':
        require dirname(__DIR__) . '/Views/countries/madagascar.php';
        break;

    case 'malawi':
        require dirname(__DIR__) . '/Views/countries/malawi.php';
        break;

    case 'malaysia':
        require dirname(__DIR__) . '/Views/countries/malaysia.php';
        break;

    case 'maldives':
        require dirname(__DIR__) . '/Views/countries/maldives.php';
        break;

    case 'mali':
        require dirname(__DIR__) . '/Views/countries/mali.php';
        break;

    case 'malta':
        require dirname(__DIR__) . '/Views/countries/malta.php';
        break;

    case 'marshall_islands':
        require dirname(__DIR__) . '/Views/countries/marshall_islands.php';
        break;

    case 'mauritania':
        require dirname(__DIR__) . '/Views/countries/mauritania.php';
        break;
    
    case 'mauritius':
        require dirname(__DIR__) . '/Views/countries/mauritius.php';
        break;

    case 'mexico':
        require dirname(__DIR__) . '/Views/countries/mexico.php';
        break;

    case 'micronesia':
        require dirname(__DIR__) . '/Views/countries/micronesia.php';
        break;

    case 'moldova':
        require dirname(__DIR__) . '/Views/countries/moldova.php';
        break;

    case 'monaco':
        require dirname(__DIR__) . '/Views/countries/monaco.php';
        break;

    case 'mongolia':
        require dirname(__DIR__) . '/Views/countries/mongolia.php';
        break;

    case 'montenegro':
        require dirname(__DIR__) . '/Views/countries/montenegro.php';
        break;

    case 'morocco':
        require dirname(__DIR__) . '/Views/countries/morocco.php';
        break;

    case 'mozambique':
        require dirname(__DIR__) . '/Views/countries/mozambique.php';
        break;

    case 'namibia':
        require dirname(__DIR__) . '/Views/countries/namibia.php';
        break;

    case 'nauru':
        require dirname(__DIR__) . '/Views/countries/nauru.php';
        break;

    case 'nepal':
        require dirname(__DIR__) . '/Views/countries/nepal.php';
        break;

    case 'netherlands':
        require dirname(__DIR__) . '/Views/countries/netherlands.php';
        break;

    case 'new_zealand':
        require dirname(__DIR__) . '/Views/countries/new_zealand.php';
        break;

    case 'nicaragua':
        require dirname(__DIR__) . '/Views/countries/nicaragua.php';
        break;
    
    case 'niger':
        require dirname(__DIR__) . '/Views/countries/niger.php';
        break;

    case 'nigeria':
        require dirname(__DIR__) . '/Views/countries/nigeria.php';
        break;

    case 'north_macedonia':
        require dirname(__DIR__) . '/Views/countries/north_macedonia.php';
        break;

    case 'norway':
        require dirname(__DIR__) . '/Views/countries/norway.php';
        break;

    case 'oman':
        require dirname(__DIR__) . '/Views/countries/oman.php';
        break;

    case 'pakistan':
        require dirname(__DIR__) . '/Views/countries/pakistan.php';
        break;

    case 'palau':
        require dirname(__DIR__) . '/Views/countries/palau.php';
        break;

    case 'panama':
        require dirname(__DIR__) . '/Views/countries/panama.php';
        break;

    case 'papua_new_guinea':
        require dirname(__DIR__) . '/Views/countries/papua_new_guinea.php';
        break;

    case 'paraguay':
        require dirname(__DIR__) . '/Views/countries/paraguay.php';
        break;

    case 'peru':
        require dirname(__DIR__) . '/Views/countries/peru.php';
        break;

    case 'philippines':
        require dirname(__DIR__) . '/Views/countries/philippines.php';
        break;

    case 'poland':
        require dirname(__DIR__) . '/Views/countries/poland.php';
        break;

    case 'portugal':
        require dirname(__DIR__) . '/Views/countries/portugal.php';
        break;

    case 'qatar':
        require dirname(__DIR__) . '/Views/countries/qatar.php';
        break;

    case 'romania':
        require dirname(__DIR__) . '/Views/countries/romania.php';
        break;

    case 'russia':
        require dirname(__DIR__) . '/Views/countries/russia.php';
        break;

    case 'rwanda':
        require dirname(__DIR__) . '/Views/countries/rwanda.php';
        break;

    case 'sao_tome_and_principe':
        require dirname(__DIR__) . '/Views/countries/sao_tome_and_principe.php';
        break;

    case 'saudi_arabia':
        require dirname(__DIR__) . '/Views/countries/saudi_arabia.php';
        break;

    case 'senegal':
        require dirname(__DIR__) . '/Views/countries/senegal.php';
        break;

    case 'serbia':
        require dirname(__DIR__) . '/Views/countries/serbia.php';
        break;

    case 'seychelles':
        require dirname(__DIR__) . '/Views/countries/seychelles.php';
        break;

    case 'sierra_leone':
        require dirname(__DIR__) . '/Views/countries/sierra_leone.php';
        break;

    case 'singapore':
        require dirname(__DIR__) . '/Views/countries/singapore.php';
        break;

    case 'slovakia':
        require dirname(__DIR__) . '/Views/countries/slovakia.php';
        break;

    case 'slovenia':
        require dirname(__DIR__) . '/Views/countries/slovenia.php';
        break;

    case 'solomon_islands':
        require dirname(__DIR__) . '/Views/countries/solomon_islands.php';
        break;

    case 'somalia':
        require dirname(__DIR__) . '/Views/countries/somalia.php';
        break;

    case 'south_africa':
        require dirname(__DIR__) . '/Views/countries/south_africa.php';
        break;

    case 'south_sudan':
        require dirname(__DIR__) . '/Views/countries/south_sudan.php';
        break;

    case 'spain':
        require dirname(__DIR__) . '/Views/countries/spain.php';
        break;

    case 'sri_lanka':
        require dirname(__DIR__) . '/Views/countries/sri_lanka.php';
        break;

    case 'sudan':
        require dirname(__DIR__) . '/Views/countries/sudan.php';
        break;

    case 'suriname':
        require dirname(__DIR__) . '/Views/countries/suriname.php';
        break;

    case 'sweden':
        require dirname(__DIR__) . '/Views/countries/sweden.php';
        break;

    case 'switzerland':
        require dirname(__DIR__) . '/Views/countries/switzerland.php';
        break;

    case 'tajikistan':
        require dirname(__DIR__) . '/Views/countries/tajikistan.php';
        break;

    case 'tanzania':
        require dirname(__DIR__) . '/Views/countries/tanzania.php';
        break;

    case 'thailand':
        require dirname(__DIR__) . '/Views/countries/thailand.php';
        break;

    case 'togo':
        require dirname(__DIR__) . '/Views/countries/togo.php';
        break;

    case 'tonga':
        require dirname(__DIR__) . '/Views/countries/tonga.php';
        break;

    case 'trinidad_and_tobago':
        require dirname(__DIR__) . '/Views/countries/trinidad_and_tobago.php';
        break;

    case 'tunisia':
        require dirname(__DIR__) . '/Views/countries/tunisia.php';
        break;

    case 'turkey':
        require dirname(__DIR__) . '/Views/countries/turkey.php';
        break;

    case 'turkmenistan':
        require dirname(__DIR__) . '/Views/countries/turkmenistan.php';
        break;

    case 'tuvalu':
        require dirname(__DIR__) . '/Views/countries/tuvalu.php';
        break;

    case 'uganda':
        require dirname(__DIR__) . '/Views/countries/uganda.php';
        break;

    case 'ukraine':
        require dirname(__DIR__) . '/Views/countries/ukraine.php';
        break;

    case 'united_arab_emirates':
        require dirname(__DIR__) . '/Views/countries/united_arab_emirates.php';
        break;

    case 'united_kingdom':
        require dirname(__DIR__) . '/Views/countries/united_kingdom.php';
        break;

    case 'united_states':
        require dirname(__DIR__) . '/Views/countries/united_states.php';
        break;

    case 'uruguay':
        require dirname(__DIR__) . '/Views/countries/uruguay.php';
        break;

    case 'uzbekistan':
        require dirname(__DIR__) . '/Views/countries/uzbekistan.php';
        break;

    case 'vanuatu':
        require dirname(__DIR__) . '/Views/countries/vanuatu.php';
        break;

    case 'vatican_city':
        require dirname(__DIR__) . '/Views/countries/vatican_city.php';
        break;

    case 'venezuela':
        require dirname(__DIR__) . '/Views/countries/venezuela.php';
        break;

    case 'vietnam':
        require dirname(__DIR__) . '/Views/countries/vietnam.php';
        break;

    case 'wales':
        require dirname(__DIR__) . '/Views/countries/wales.php';
        break;

    case 'yemen':
        require dirname(__DIR__) . '/Views/countries/yemen.php';
        break;

    case 'zambia':
        require dirname(__DIR__) . '/Views/countries/zambia.php';
        break;

    case 'zimbabwe':
        require dirname(__DIR__) . '/Views/countries/zimbabwe.php';
        break;









    case 'getresearchsitedata':
        require dirname(__DIR__) . '/Models/getresearchsitedata.php';
        break;

    case 'getpapersdata':
        require dirname(__DIR__) . '/Models/getpapersdata.php';
        break;

    case 'getpapersdataforadmin':
        require dirname(__DIR__) . '/Models/getpapersdataforadmin.php';
        break;

    case 'getmagazinedata':
        require dirname(__DIR__) . '/Models/getmagazinedata.php';
        break;

    case 'getjournaldata':
        require dirname(__DIR__) . '/Models/getjournaldata.php';
        break;

    case 'getnewspaperdata':
        require dirname(__DIR__) . '/Models/getnewspaperdata.php';
        break;

    case 'getconferencedata':
        require dirname(__DIR__) . '/Models/getconferencedata.php';
        break;

    case 'getytchanneldata':
        require dirname(__DIR__) . '/Models/getytchanneldata.php';
        break;

    case 'getscientistdata':
        require dirname(__DIR__) . '/Models/getscientistdata.php';
        break;

    case 'getmoviedata':
        require dirname(__DIR__) . '/Models/getmoviedata.php';
        break;

    case 'getwebseriesdata':
        require dirname(__DIR__) . '/Models/getwebseriesdata.php';
        break;

    case 'getawards':
        require dirname(__DIR__) . '/Models/getawards.php';
        break;

    case 'getobservatories':
        require dirname(__DIR__) . '/Models/getobservatories.php';
        break;

    case 'gettelescopeworkshop':
        require dirname(__DIR__) . '/Models/gettelescopeworkshop.php';
        break;

    case 'getfeedbackdata':
        require dirname(__DIR__) . '/Models/getfeedbackdata.php';
        break;

    case 'getchatmsg':
        require dirname(__DIR__) . '/Models/getchatmsg.php';
        break;

    case 'savechat':
        require dirname(__DIR__) . '/Models/savechat.php';
        break;

    case 'showallregusers':
        require dirname(__DIR__) . '/Models/showallregusers.php';
        break;

    case 'getusernotifications':
        require dirname(__DIR__) . '/Models/getusernotifications.php';
        break;

    case 'getsubmittedpapersdata':
        require dirname(__DIR__) . '/Models/getsubmittedpapersdata.php';
        break;

    case 'getsubmittedfeedbackdata':
        require dirname(__DIR__) . '/Models/getsubmittedfeedbackdata.php';
        break;

    case 'getuserlogindata':
        require dirname(__DIR__) . '/Models/getuserlogindata.php';
        break;

    case 'checklogin':
        require dirname(__DIR__) . '/Models/checklogin.php';
        break;





















    case 'getafghanistandata':
        require dirname(__DIR__) . '/Models/world/getafghanistandata.php';
        break;

    case 'getalbaniadata':
        require dirname(__DIR__) . '/Models/world/getalbaniadata.php';
        break;

    case 'getalgeriadata':
        require dirname(__DIR__) . '/Models/world/getalgeriadata.php';
        break;

    case 'getandorradata':
        require dirname(__DIR__) . '/Models/world/getandorradata.php';
        break;

    case 'getangoladata':
        require dirname(__DIR__) . '/Models/world/getangoladata.php';
        break;

    case 'getantiguaandbarbudadata':
        require dirname(__DIR__) . '/Models/world/getantiguaandbarbudadata.php';
        break;

    case 'getargentinadata':
        require dirname(__DIR__) . '/Models/world/getargentinadata.php';
        break;

    case 'getarmeniadata':
        require dirname(__DIR__) . '/Models/world/getarmeniadata.php';
        break;

    case 'getaustraliadata':
        require dirname(__DIR__) . '/Models/world/getaustraliadata.php';
        break;

    case 'getaustriadata':
        require dirname(__DIR__) . '/Models/world/getaustriadata.php';
        break;

    case 'getazerbaijandata':
        require dirname(__DIR__) . '/Models/world/getazerbaijandata.php';
        break;

    case 'getbahamasdata':
        require dirname(__DIR__) . '/Models/world/getbahamasdata.php';
        break;

    case 'getbahraindata':
        require dirname(__DIR__) . '/Models/world/getbahraindata.php';
        break;

    case 'getbangladeshdata':
        require dirname(__DIR__) . '/Models/world/getbangladeshdata.php';
        break;

    case 'getbarbadosdata':
        require dirname(__DIR__) . '/Models/world/getbarbadosdata.php';
        break;

    case 'getbelarusdata':
        require dirname(__DIR__) . '/Models/world/getbelarusdata.php';
        break;

    case 'getbelgiumdata':
        require dirname(__DIR__) . '/Models/world/getbelgiumdata.php';
        break;

    case 'getbelizedata':
        require dirname(__DIR__) . '/Models/world/getbelizedata.php';
        break;

    case 'getbenindata':
        require dirname(__DIR__) . '/Models/world/getbenindata.php';
        break;

    case 'getbhutandata':
        require dirname(__DIR__) . '/Models/world/getbhutandata.php';
        break;

    case 'getboliviadata':
        require dirname(__DIR__) . '/Models/world/getboliviadata.php';
        break;

    case 'getbosniaandherzegovinadata':
        require dirname(__DIR__) . '/Models/world/getbosniaandherzegovinadata.php';
        break;

    case 'getbotswanadata':
        require dirname(__DIR__) . '/Models/world/getbotswanadata.php';
        break;

    case 'getbrazildata':
        require dirname(__DIR__) . '/Models/world/getbrazildata.php';
        break;

    case 'getbruneidata':
        require dirname(__DIR__) . '/Models/world/getbruneidata.php';
        break;

    case 'getbulgariadata':
        require dirname(__DIR__) . '/Models/world/getbulgariadata.php';
        break;

    case 'getburkinafasodata':
        require dirname(__DIR__) . '/Models/world/getburkinafasodata.php';
        break;

    case 'getburundidata':
        require dirname(__DIR__) . '/Models/world/getburundidata.php';
        break;

    case 'getcaboverdedata':
        require dirname(__DIR__) . '/Models/world/getcaboverdedata.php';
        break;

    case 'getcambodiadata':
        require dirname(__DIR__) . '/Models/world/getcambodiadata.php';
        break;

    case 'getcameroondata':
        require dirname(__DIR__) . '/Models/world/getcameroondata.php';
        break;

    case 'getcanadadata':
        require dirname(__DIR__) . '/Models/world/getcanadadata.php';
        break;

    case 'getcentralafricanrepublicdata':
        require dirname(__DIR__) . '/Models/world/getcentralafricanrepublicdata.php';
        break;

    case 'getchaddata':
        require dirname(__DIR__) . '/Models/world/getchaddata.php';
        break;

    case 'getchiledata':
        require dirname(__DIR__) . '/Models/world/getchiledata.php';
        break;

    case 'getchinadata':
        require dirname(__DIR__) . '/Models/world/getchinadata.php';
        break;

    case 'getcolombiadata':
        require dirname(__DIR__) . '/Models/world/getcolombiadata.php';
        break;

    case 'getcomorosdata':
        require dirname(__DIR__) . '/Models/world/getcomorosdata.php';
        break;

    case 'getcongo(congo-brazzaville)data':
        require dirname(__DIR__) . '/Models/world/getcongo(congo-brazzaville)data.php';
        break;

    case 'getcongo_democraticrepublicofthecongokinshasadata':
        require dirname(__DIR__) . '/Models/world/getcongo_democraticrepublicofthecongokinshasadata.php';
        break;

    case 'getcostaricadata':
        require dirname(__DIR__) . '/Models/world/getcostaricadata.php';
        break;

    case 'getcroatiadata':
        require dirname(__DIR__) . '/Models/world/getcroatiadata.php';
        break;

    case 'getcubadata':
        require dirname(__DIR__) . '/Models/world/getcubadata.php';
        break;

    case 'getcyprusdata':
        require dirname(__DIR__) . '/Models/world/getcyprusdata.php';
        break;

    case 'getczechiadata':
        require dirname(__DIR__) . '/Models/world/getczechiadata.php';
        break;

    case 'getdenmarkdata':
        require dirname(__DIR__) . '/Models/world/getdenmarkdata.php';
        break;

    case 'getdjiboutidata':
        require dirname(__DIR__) . '/Models/world/getdjiboutidata.php';
        break;

    case 'getdominicadata':
        require dirname(__DIR__) . '/Models/world/getdominicadata.php';
        break;

    case 'getdominicanrepublicdata':
        require dirname(__DIR__) . '/Models/world/getdominicanrepublicdata.php';
        break;

    case 'getecuadordata':
        require dirname(__DIR__) . '/Models/world/getecuadordata.php';
        break;

    case 'getegyptdata':
        require dirname(__DIR__) . '/Models/world/getegyptdata.php';
        break;

    case 'getelsalvadordata':
        require dirname(__DIR__) . '/Models/world/getelsalvadordata.php';
        break;

    case 'getequatorialguineadata':
        require dirname(__DIR__) . '/Models/world/getequatorialguineadata.php';
        break;

    case 'geteritreadata':
        require dirname(__DIR__) . '/Models/world/geteritreadata.php';
        break;

    case 'getestoniadata':
        require dirname(__DIR__) . '/Models/world/getestoniadata.php';
        break;

    case 'geteswatinidata':
        require dirname(__DIR__) . '/Models/world/geteswatinidata.php';
        break;

    case 'getethiopiadata':
        require dirname(__DIR__) . '/Models/world/getethiopiadata.php';
        break;

    case 'getfijidata':
        require dirname(__DIR__) . '/Models/world/getfijidata.php';
        break;

    case 'getfinlanddata':
        require dirname(__DIR__) . '/Models/world/getfinlanddata.php';
        break;

    case 'getfrancedata':
        require dirname(__DIR__) . '/Models/world/getfrancedata.php';
        break;

    case 'getgabondata':
        require dirname(__DIR__) . '/Models/world/getgabondata.php';
        break;

    case 'getgambiadata':
        require dirname(__DIR__) . '/Models/world/getgambiadata.php';
        break;

    case 'getgeorgiadata':
        require dirname(__DIR__) . '/Models/world/getgeorgiadata.php';
        break;

    case 'getgermanydata':
        require dirname(__DIR__) . '/Models/world/getgermanydata.php';
        break;

    case 'getghanadata':
        require dirname(__DIR__) . '/Models/world/getghanadata.php';
        break;

    case 'getgreecedata':
        require dirname(__DIR__) . '/Models/world/getgreecedata.php';
        break;

    case 'getgrenadadata':
        require dirname(__DIR__) . '/Models/world/getgrenadadata.php';
        break;

    case 'getguatemaladata':
        require dirname(__DIR__) . '/Models/world/getguatemaladata.php';
        break;

    case 'getguineadata':
        require dirname(__DIR__) . '/Models/world/getguineadata.php';
        break;

    case 'getguinea-bissaudata':
        require dirname(__DIR__) . '/Models/world/getguinea-bissaudata.php';
        break;

    case 'getguyanadata':
        require dirname(__DIR__) . '/Models/world/getguyanadata.php';
        break;

    case 'gethaitidata':
        require dirname(__DIR__) . '/Models/world/gethaitidata.php';
        break;

    case 'gethondurasdata':
        require dirname(__DIR__) . '/Models/world/gethondurasdata.php';
        break;

    case 'gethungarydata':
        require dirname(__DIR__) . '/Models/world/gethungarydata.php';
        break;

    case 'geticelanddata':
        require dirname(__DIR__) . '/Models/world/geticelanddata.php';
        break;

    case 'getindiadata':
        require dirname(__DIR__) . '/Models/world/getindiadata.php';
        break;

    case 'getindonesiadata':
        require dirname(__DIR__) . '/Models/world/getindonesiadata.php';
        break;

    case 'getirandata':
        require dirname(__DIR__) . '/Models/world/getirandata.php';
        break;

    case 'getiraqdata':
        require dirname(__DIR__) . '/Models/world/getiraqdata.php';
        break;

    case 'getirelanddata':
        require dirname(__DIR__) . '/Models/world/getirelanddata.php';
        break;

    case 'getisraeldata':
        require dirname(__DIR__) . '/Models/world/getisraeldata.php';
        break;

    case 'getitalydata':
        require dirname(__DIR__) . '/Models/world/getitalydata.php';
        break;

    case 'getjamaicadata':
        require dirname(__DIR__) . '/Models/world/getjamaicadata.php';
        break;

    case 'getjapandata':
        require dirname(__DIR__) . '/Models/world/getjapandata.php';
        break;

    case 'getjordandata':
        require dirname(__DIR__) . '/Models/world/getjordandata.php';
        break;

    case 'getkazakhstandata':
        require dirname(__DIR__) . '/Models/world/getkazakhstandata.php';
        break;

    case 'getkenyadata':
        require dirname(__DIR__) . '/Models/world/getkenyadata.php';
        break;

    case 'getkiribatidata':
        require dirname(__DIR__) . '/Models/world/getkiribatidata.php';
        break;

    case 'getnorthkoreadata':
        require dirname(__DIR__) . '/Models/world/getnorthkoreadata.php';
        break;

    case 'getsouthkoreadata':
        require dirname(__DIR__) . '/Models/world/getsouthkoreadata.php';
        break;

    case 'getkuwaitdata':
        require dirname(__DIR__) . '/Models/world/getkuwaitdata.php';
        break;

    case 'getkyrgyzstandata':
        require dirname(__DIR__) . '/Models/world/getkyrgyzstandata.php';
        break;

    case 'getlaosdata':
        require dirname(__DIR__) . '/Models/world/getlaosdata.php';
        break;

    case 'getlatviadata':
        require dirname(__DIR__) . '/Models/world/getlatviadata.php';
        break;

    case 'getlebanondata':
        require dirname(__DIR__) . '/Models/world/getlebanondata.php';
        break;

    case 'getlesothodata':
        require dirname(__DIR__) . '/Models/world/getlesothodata.php';
        break;

    case 'getliberiadata':
        require dirname(__DIR__) . '/Models/world/getliberiadata.php';
        break;

    case 'getlibyadata':
        require dirname(__DIR__) . '/Models/world/getlibyadata.php';
        break;

    case 'getliechtensteindata':
        require dirname(__DIR__) . '/Models/world/getliechtensteindata.php';
        break;

    case 'getlithuaniadata':
        require dirname(__DIR__) . '/Models/world/getlithuaniadata.php';
        break;

    case 'getluxembourgdata':
        require dirname(__DIR__) . '/Models/world/getluxembourgdata.php';
        break;

    case 'getmadagascardata':
        require dirname(__DIR__) . '/Models/world/getmadagascardata.php';
        break;

    case 'getmalawidata':
        require dirname(__DIR__) . '/Models/world/getmalawidata.php';
        break;

    case 'getmalaysiadata':
        require dirname(__DIR__) . '/Models/world/getmalaysiadata.php';
        break;

    case 'getmaldivesdata':
        require dirname(__DIR__) . '/Models/world/getmaldivesdata.php';
        break;

    case 'getmalidata':
        require dirname(__DIR__) . '/Models/world/getmalidata.php';
        break;

    case 'getmaltadata':
        require dirname(__DIR__) . '/Models/world/getmaltadata.php';
        break;

    case 'getmarshallislandsdata':
        require dirname(__DIR__) . '/Models/world/getmarshallislandsdata.php';
        break;

    case 'getmauritaniadata':
        require dirname(__DIR__) . '/Models/world/getmauritaniadata.php';
        break;

    case 'getmauritiusdata':
        require dirname(__DIR__) . '/Models/world/getmauritiusdata.php';
        break;

    case 'getmexicodata':
        require dirname(__DIR__) . '/Models/world/getmexicodata.php';
        break;

    case 'getmicronesiadata':
        require dirname(__DIR__) . '/Models/world/getmicronesiadata.php';
        break;

    case 'getmoldovadata':
        require dirname(__DIR__) . '/Models/world/getmoldovadata.php';
        break;

    case 'getmonacodata':
        require dirname(__DIR__) . '/Models/world/getmonacodata.php';
        break;

    case 'getmongoliadata':
        require dirname(__DIR__) . '/Models/world/getmongoliadata.php';
        break;

    case 'getmontenegrodata':
        require dirname(__DIR__) . '/Models/world/getmontenegrodata.php';
        break;

    case 'getmoroccodata':
        require dirname(__DIR__) . '/Models/world/getmoroccodata.php';
        break;

    case 'getmozambiquedata':
        require dirname(__DIR__) . '/Models/world/getmozambiquedata.php';
        break;

    case 'getnamibiadata':
        require dirname(__DIR__) . '/Models/world/getnamibiadata.php';
        break;

    case 'getnaurudata':
        require dirname(__DIR__) . '/Models/world/getnaurudata.php';
        break;

    case 'getnepaldata':
        require dirname(__DIR__) . '/Models/world/getnepaldata.php';
        break;

    case 'getnetherlandsdata':
        require dirname(__DIR__) . '/Models/world/getnetherlandsdata.php';
        break;

    case 'getnewzealanddata':
        require dirname(__DIR__) . '/Models/world/getnewzealanddata.php';
        break;

    case 'getnicaraguadata':
        require dirname(__DIR__) . '/Models/world/getnicaraguadata.php';
        break;

    case 'getnigerdata':
        require dirname(__DIR__) . '/Models/world/getnigerdata.php';
        break;

    case 'getnigeriadata':
        require dirname(__DIR__) . '/Models/world/getnigeriadata.php';
        break;

    case 'getnorthmacedoniadata':
        require dirname(__DIR__) . '/Models/world/getnorthmacedoniadata.php';
        break;

    case 'getnorwaydata':
        require dirname(__DIR__) . '/Models/world/getnorwaydata.php';
        break;

    case 'getomandata':
        require dirname(__DIR__) . '/Models/world/getomandata.php';
        break;

    case 'getpakistandata':
        require dirname(__DIR__) . '/Models/world/getpakistandata.php';
        break;

    case 'getpalaudata':
        require dirname(__DIR__) . '/Models/world/getpalaudata.php';
        break;

    case 'getpanamadata':
        require dirname(__DIR__) . '/Models/world/getpanamadata.php';
        break;

    case 'getpapuanewguineadata':
        require dirname(__DIR__) . '/Models/world/getpapuanewguineadata.php';
        break;

    case 'getparaguaydata':
        require dirname(__DIR__) . '/Models/world/getparaguaydata.php';
        break;

    case 'getperudata':
        require dirname(__DIR__) . '/Models/world/getperudata.php';
        break;

    case 'getphilippinesdata':
        require dirname(__DIR__) . '/Models/world/getphilippinesdata.php';
        break;

    case 'getpolanddata':
        require dirname(__DIR__) . '/Models/world/getpolanddata.php';
        break;

    case 'getportugaldata':
        require dirname(__DIR__) . '/Models/world/getportugaldata.php';
        break;

    case 'getqatardata':
        require dirname(__DIR__) . '/Models/world/getqatardata.php';
        break;

    case 'getromaniadata':
        require dirname(__DIR__) . '/Models/world/getromaniadata.php';
        break;

    case 'getrussiadata':
        require dirname(__DIR__) . '/Models/world/getrussiadata.php';
        break;

    case 'getrwandadata':
        require dirname(__DIR__) . '/Models/world/getrwandadata.php';
        break;

    case 'getsaotomeandprincipedata':
        require dirname(__DIR__) . '/Models/world/getsaotomeandprincipedata.php';
        break;

    case 'getsaudiarabiadata':
        require dirname(__DIR__) . '/Models/world/getsaudiarabiadata.php';
        break;

    case 'getsenegaldata':
        require dirname(__DIR__) . '/Models/world/getsenegaldata.php';
        break;

    case 'getserbiadata':
        require dirname(__DIR__) . '/Models/world/getserbiadata.php';
        break;

    case 'getseychellesdata':
        require dirname(__DIR__) . '/Models/world/getseychellesdata.php';
        break;

    case 'getsierraleonedata':
        require dirname(__DIR__) . '/Models/world/getsierraleonedata.php';
        break;

    case 'getsingaporedata':
        require dirname(__DIR__) . '/Models/world/getsingaporedata.php';
        break;

    case 'getslovakiadata':
        require dirname(__DIR__) . '/Models/world/getslovakiadata.php';
        break;

    case 'getsloveniadata':
        require dirname(__DIR__) . '/Models/world/getsloveniadata.php';
        break;

    case 'getsolomonislandsdata':
        require dirname(__DIR__) . '/Models/world/getsolomonislandsdata.php';
        break;

    case 'getsomaliadata':
        require dirname(__DIR__) . '/Models/world/getsomaliadata.php';
        break;

    case 'getsouthafricadata':
        require dirname(__DIR__) . '/Models/world/getsouthafricadata.php';
        break;

    case 'getsouthsudandata':
        require dirname(__DIR__) . '/Models/world/getsouthsudandata.php';
        break;

    case 'getspaindata':
        require dirname(__DIR__) . '/Models/world/getspaindata.php';
        break;

    case 'getsrilankadata':
        require dirname(__DIR__) . '/Models/world/getsrilankadata.php';
        break;

    case 'getsudandata':
        require dirname(__DIR__) . '/Models/world/getsudandata.php';
        break;

    case 'getsurinamedata':
        require dirname(__DIR__) . '/Models/world/getsurinamedata.php';
        break;

    case 'getswedendata':
        require dirname(__DIR__) . '/Models/world/getswedendata.php';
        break;

    case 'getswitzerlanddata':
        require dirname(__DIR__) . '/Models/world/getswitzerlanddata.php';
        break;

    case 'gettajikistandata':
        require dirname(__DIR__) . '/Models/world/gettajikistandata.php';
        break;

    case 'gettanzaniadata':
        require dirname(__DIR__) . '/Models/world/gettanzaniadata.php';
        break;

    case 'getthailanddata':
        require dirname(__DIR__) . '/Models/world/getthailanddata.php';
        break;

    case 'gettogodata':
        require dirname(__DIR__) . '/Models/world/gettogodata.php';
        break;

    case 'gettongadata':
        require dirname(__DIR__) . '/Models/world/gettongadata.php';
        break;

    case 'gettrinidadandtobagodata':
        require dirname(__DIR__) . '/Models/world/gettrinidadandtobagodata.php';
        break;

    case 'gettunisiadata':
        require dirname(__DIR__) . '/Models/world/gettunisiadata.php';
        break;

    case 'getturkeydata':
        require dirname(__DIR__) . '/Models/world/getturkeydata.php';
        break;

    case 'getturkmenistandata':
        require dirname(__DIR__) . '/Models/world/getturkmenistandata.php';
        break;

    case 'gettuvaludata':
        require dirname(__DIR__) . '/Models/world/gettuvaludata.php';
        break;

    case 'getugandadata':
        require dirname(__DIR__) . '/Models/world/getugandadata.php';
        break;

    case 'getukrainedata':
        require dirname(__DIR__) . '/Models/world/getukrainedata.php';
        break;

    case 'getunitedarabemiratesdata':
        require dirname(__DIR__) . '/Models/world/getunitedarabemiratesdata.php';
        break;

    case 'getunitedkingdomdata':
        require dirname(__DIR__) . '/Models/world/getunitedkingdomdata.php';
        break;

    case 'getunitedstatesdata':
        require dirname(__DIR__) . '/Models/world/getunitedstatesdata.php';
        break;

    case 'geturuguaydata':
        require dirname(__DIR__) . '/Models/world/geturuguaydata.php';
        break;

    case 'getuzbekistandata':
        require dirname(__DIR__) . '/Models/world/getuzbekistandata.php';
        break;

    case 'getvanuatudata':
        require dirname(__DIR__) . '/Models/world/getvanuatudata.php';
        break;

    case 'getvaticancitydata':
        require dirname(__DIR__) . '/Models/world/getvaticancitydata.php';
        break;

    case 'getvenezueladata':
        require dirname(__DIR__) . '/Models/world/getvenezueladata.php';
        break;

    case 'getvietnamdata':
        require dirname(__DIR__) . '/Models/world/getvietnamdata.php';
        break;

    case 'getwalesdata':
        require dirname(__DIR__) . '/Models/world/getwalesdata.php';
        break;

    case 'getyemendata':
        require dirname(__DIR__) . '/Models/world/getyemendata.php';
        break;

    case 'getzambiadata':
        require dirname(__DIR__) . '/Models/world/getzambiadata.php';
        break;

    case 'getzimbabwedata':
        require dirname(__DIR__) . '/Models/world/getzimbabwedata.php';
        break;

    default:
        http_response_code(404);
        require dirname(__DIR__) . '/Views/404.php';
        break;
}*/

$response = $router->dispatch($request);

// Emit or echo response
$emitter = new SapiEmitter;
$emitter->emit($response);

?>
