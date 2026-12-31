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
use App\Controllers\User\ChangePasswordController;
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
use App\Controllers\Admin\AdminController;
use App\Controllers\User\DashboardController;

use App\Controllers\Error\ErrorController;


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



use App\Controllers\Countries\L\LaosController;
use App\Controllers\Countries\L\LatviaController;
use App\Controllers\Countries\L\LebanonController;
use App\Controllers\Countries\L\LesothoController;
use App\Controllers\Countries\L\LiberiaController;
use App\Controllers\Countries\L\LibyaController;
use App\Controllers\Countries\L\LiechtensteinController;
use App\Controllers\Countries\L\LithuaniaController;
use App\Controllers\Countries\L\LuxembourgController;



use App\Controllers\Countries\M\MadagascarController;
use App\Controllers\Countries\M\MalawiController;
use App\Controllers\Countries\M\MalaysiaController;
use App\Controllers\Countries\M\MaldivesController;
use App\Controllers\Countries\M\MaliController;
use App\Controllers\Countries\M\MaltaController;
use App\Controllers\Countries\M\MarshallIslandsController;
use App\Controllers\Countries\M\MauritaniaController;
use App\Controllers\Countries\M\MauritiusController;
use App\Controllers\Countries\M\MexicoController;
use App\Controllers\Countries\M\MicronesiaController;
use App\Controllers\Countries\M\MoldovaController;
use App\Controllers\Countries\M\MonacoController;
use App\Controllers\Countries\M\MongoliaController;
use App\Controllers\Countries\M\MontenegroController;
use App\Controllers\Countries\M\MoroccoController;
use App\Controllers\Countries\M\MozambiqueController;


use App\Controllers\Countries\N\NamibiaController;
use App\Controllers\Countries\N\NauruController;
use App\Controllers\Countries\N\NepalController;
use App\Controllers\Countries\N\NetherlandsController;
use App\Controllers\Countries\N\NewZealandController;
use App\Controllers\Countries\N\NicaraguaController;
use App\Controllers\Countries\N\NigerController;
use App\Controllers\Countries\N\NigeriaController;
use App\Controllers\Countries\N\NorthMacedoniaController;
use App\Controllers\Countries\N\NorwayController;




use App\Controllers\Countries\O\OmanController;



use App\Controllers\Countries\P\PakistanController;
use App\Controllers\Countries\P\PalauController;
use App\Controllers\Countries\P\PanamaController;
use App\Controllers\Countries\P\PapuaNewGuineaController;
use App\Controllers\Countries\P\ParaguayController;
use App\Controllers\Countries\P\PeruController;
use App\Controllers\Countries\P\PhilippinesController;
use App\Controllers\Countries\P\PolandController;
use App\Controllers\Countries\P\PortugalController;






use App\Controllers\Countries\Q\QatarController;







use App\Controllers\Countries\R\RomaniaController;
use App\Controllers\Countries\R\RussiaController;
use App\Controllers\Countries\R\RwandaController;






use App\Controllers\Countries\S\SaoTomeAndPrincipeController;
use App\Controllers\Countries\S\SaudiArabiaController;
use App\Controllers\Countries\S\SenegalController;
use App\Controllers\Countries\S\SerbiaController;
use App\Controllers\Countries\S\SeychellesController;
use App\Controllers\Countries\S\SierraLeoneController;
use App\Controllers\Countries\S\SingaporeController;
use App\Controllers\Countries\S\SlovakiaController;
use App\Controllers\Countries\S\SloveniaController;
use App\Controllers\Countries\S\SolomonIslandsController;
use App\Controllers\Countries\S\SomaliaController;
use App\Controllers\Countries\S\SouthAfricaController;
use App\Controllers\Countries\S\SouthSudanController;
use App\Controllers\Countries\S\SpainController;
use App\Controllers\Countries\S\SriLankaController;
use App\Controllers\Countries\S\SudanController;
use App\Controllers\Countries\S\SurinameController;
use App\Controllers\Countries\S\SwedenController;
use App\Controllers\Countries\S\SwitzerlandController;






use App\Controllers\Countries\T\TajikistanController;
use App\Controllers\Countries\T\TanzaniaController;
use App\Controllers\Countries\T\ThailandController;
use App\Controllers\Countries\T\TogoController;
use App\Controllers\Countries\T\TongaController;
use App\Controllers\Countries\T\TrinidadAndTobagoController;
use App\Controllers\Countries\T\TunisiaController;
use App\Controllers\Countries\T\TurkeyController;
use App\Controllers\Countries\T\TurkmenistanController;
use App\Controllers\Countries\T\TuvaluController;




use App\Controllers\Countries\U\UgandaController;
use App\Controllers\Countries\U\UkraineController;
use App\Controllers\Countries\U\UnitedArabEmiratesController;
use App\Controllers\Countries\U\UnitedKingdomController;
use App\Controllers\Countries\U\USAController;
use App\Controllers\Countries\U\UruguayController;
use App\Controllers\Countries\U\UzbekistanController;





use App\Controllers\Countries\V\VanuatuController;
use App\Controllers\Countries\V\VaticanCityController;
use App\Controllers\Countries\V\VenezuelaController;
use App\Controllers\Countries\V\VietnamController;



use App\Controllers\Countries\W\WalesController;



use App\Controllers\Countries\Y\YemenController;



use App\Controllers\Countries\Z\ZambiaController;
use App\Controllers\Countries\Z\ZimbabweController;



// Include the session file
require_once dirname(__DIR__) . '/Views/sessionstart.php';

// Creating the Request object
$request = ServerRequest::fromGlobals();


// Create router instance
$router = new Router;


// Defining Routes

// GET Routes

// Homepage
// GET Requests
$router->get("/", [HomeController::class, 'index']);
$router->get("/index", [HomeController::class, 'index']);
$router->get("/home", [HomeController::class, 'index']);



// Register Page
// GET Requests
$router->get('/register', [RegisterController::class, "index"]);
// POST Requests
$router->post('/register', [RegisterController::class, "signUp"]);



// Login Page
// GET Requests
$router->get("/login", [LoginController::class, "index"]);
// POST Requests
$router->post("/login", [LoginController::class, "signIn"]);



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
// GET Request
$router->get("/feedback", [FeedbackController::class, "index"]);
// POST Request
$router->post("/feedback", [FeedbackController::class, "storeFeedback"]);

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
// GET Request
$router->get("/submit", [SubmitController::class, "index"]);
// POST Request
$router->post("/submit", [SubmitController::class, "submitPaper"]);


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

// Latvia Page
$router->get("/latvia", [LatviaController::class, 'index']);

// Lebanon Page
$router->get("/lebanon", [LebanonController::class, "index"]);

// Lesotho Page
$router->get("/lesotho", [LesothoController::class, "index"]);

// Liberia Page
$router->get("/liberia", [LiberiaController::class, "index"]);

// Libya Page
$router->get("/libya", [LibyaController::class, "index"]);

// Liechtenstein Page
$router->get("/liechtenstein", [LiechtensteinController::class, "index"]);

// Lithuania Page
$router->get("/lithuania", [LithuaniaController::class, "index"]);

// Luxembourg Page
$router->get("/luxembourg", [LuxembourgController::class, "index"]);




// Madagascar Page
$router->get("/madagascar", [MadagascarController::class, 'index']);

// Malawi Page
$router->get("/malawi", [MalawiController::class, "index"]);

// Malaysia Page
$router->get("/malaysia", [MalaysiaController::class, "index"]);

// Maldives Page
$router->get('/maldives', [MaldivesController::class, "index"]);

// Mali Page
$router->get("/mali", [MaliController::class, "index"]);

// Malta Page
$router->get("/malta", [MaltaController::class, "index"]);

// Marshall Islands Page
$router->get("/marshallislands", [MarshallIslandsController::class, 'index']);

// Mauritania Page
$router->get("/mauritania", [MauritaniaController::class, "index"]);

// Mauritius Page
$router->get("/mauritius", [MauritiusController::class, "index"]);

// Mexico Page
$router->get('/mexico', [MexicoController::class, "index"]);

// Micronesia Page
$router->get("/micronesia", [MicronesiaController::class, "index"]);

// Moldova Page
$router->get("/moldova", [MoldovaController::class, "index"]);

// Monaco Page
$router->get("/monaco", [MonacoController::class, "index"]);

// Mongolia Page
$router->get("/mongolia", [MongoliaController::class, "index"]);

// Montenegro Page
$router->get("/montenegro", [MontenegroController::class, "index"]);

// Morocco Page
$router->get("/morocco", [MoroccoController::class, "index"]);

// Mozambique Page
$router->get("/mozambique", [MozambiqueController::class, "index"]);



// Namibia Page
$router->get("/namibia", [NamibiaController::class, "index"]);

// Nauru Page
$router->get("/nauru", [NauruController::class, "index"]);

// Nepal Page
$router->get("/nepal", [NepalController::class, "index"]);

// Netherlands Page
$router->get("/netherlands", [NetherlandsController::class, "index"]);

// New Zealand Page
$router->get("/newzealand", [NewZealandController::class, "index"]);

// Nicaragua Page
$router->get("/nicaragua", [NicaraguaController::class, "index"]);

// Niger Page
$router->get("/niger", [NigerController::class, "index"]);

// Nigeria Page
$router->get("/nigeria", [NigeriaController::class, "index"]);

// North Macedonia Page
$router->get("/northmacedonia", [NorthMacedoniaController::class, "index"]);

// Norway Page
$router->get("/norway", [NorwayController::class, "index"]);






// Oman Page
$router->get("/oman", [OmanController::class, "index"]);




// Pakistan Page
$router->get("/pakistan", [PakistanController::class, "index"]);

// Palau Page
$router->get("/palau", [PalauController::class, "index"]);

// Panama Page
$router->get("/panama", [PanamaController::class, "index"]);

// Papua New Guinea Page
$router->get("/papua", [PapuaNewGuineaController::class, "index"]);

// Paraguay Page
$router->get("/paraguay", [ParaguayController::class, "index"]);

// Peru Page
$router->get("/peru", [PeruController::class, "index"]);

// Philippines Page
$router->get("/philippines", [PhilippinesController::class, "index"]);

// Poland Page
$router->get("/poland", [PolandController::class, "index"]);

// Portugal Page
$router->get("/portugal", [PortugalController::class, "index"]);




// Qatar Page
$router->get("/qatar", [QatarController::class, "index"]);




// Romania Page
$router->get("/romania", [RomaniaController::class, "index"]);

// Russia Page
$router->get("/russia", [RussiaController::class, "index"]);

// Rwanda Page
$router->get("/rwanda", [RwandaController::class, "index"]);





// Sao Tome and Principe Page
$router->get("/sao", [SaoTomeAndPrincipeController::class, "index"]);

// Saudi Arabia Page
$router->get("/saudi", [SaudiArabiaController::class, "index"]);

// Senegal Page
$router->get("/senegal", [SenegalController::class, "index"]);

// Serbia Page
$router->get("/serbia", [SerbiaController::class, "index"]);

// Seychelles Page
$router->get("/seychelles", [SeychellesController::class, "index"]);

// Sierra Leone Page
$router->get("/sierra", [SierraLeoneController::class, "index"]);

// Singapore Page
$router->get("/singapore", [SingaporeController::class, "index"]);

// Slovakia Page
$router->get("/slovakia", [SlovakiaController::class, "index"]);

// Slovenia Page
$router->get("/slovenia", [SloveniaController::class, "index"]);

// Solomon Islands Page
$router->get("/solomon", [SolomonIslandsController::class, "index"]);

// Somalia Page
$router->get("/somalia", [SomaliaController::class, "index"]);

// South Africa Page
$router->get("/southafrica", [SouthAfricaController::class, "index"]);

// South Sudan Page
$router->get("/southsudan", [SouthSudanController::class, "index"]);

// Spain Page
$router->get("/spain", [SpainController::class, "index"]);

// Sri Lanka Page
$router->get("/srilanka", [SriLankaController::class, "index"]);

// Sudan Page
$router->get("/sudan", [SudanController::class, "index"]);

// Suriname Page
$router->get("/suriname", [SurinameController::class, "index"]);

// Sweden Page
$router->get("/sweden", [SwedenController::class, "index"]);

// Switzerland Page
$router->get("/switzerland", [SwitzerlandController::class, "index"]);




// Tajikistan Page
$router->get("/tajikistan", [TajikistanController::class, "index"]);

// Tanzania Page
$router->get("/tanzania", [TanzaniaController::class, "index"]);

// Thailand Page
$router->get("/thailand", [ThailandController::class, "index"]);

// Togo Page
$router->get("/togo", [TogoController::class, "index"]);

// Tonga Page
$router->get("/tonga", [TongaController::class, "index"]);

// Trinidad And Tobago Page
$router->get("/trinidad", [TrinidadAndTobagoController::class, "index"]);

// Tunisia Page
$router->get("/tunisia", [TunisiaController::class, "index"]);

// Turkey Page
$router->get("/turkey", [TurkeyController::class, "index"]);

// Turkmenistan Page
$router->get("/turkmenistan", [TurkmenistanController::class, "index"]);

// Tuvalu Page
$router->get("/tuvalu", [TuvaluController::class, "index"]);







// Uganda Page
$router->get("/uganda", [UgandaController::class, "index"]);

// Ukraine Page
$router->get("/ukraine", [UkraineController::class, "index"]);

// United Arab Emirates Page
$router->get("/uae", [UnitedArabEmiratesController::class, "index"]);


// United Kingdom Page
$router->get("/uk", [UnitedKingdomController::class, "index"]);

// United States of America Page
$router->get("/usa", [USAController::class, "index"]);

// Uruguay Page
$router->get("/uruguay", [UruguayController::class, "index"]);


// Uzbekistan Page
$router->get("/uzbekistan", [UzbekistanController::class, "index"]);



// Vanuatu Page
$router->get("/vanuatu", [VanuatuController::class, "index"]);

// Vatican City Page
$router->get("/vatican", [VaticanCityController::class, "index"]);

// Venezuela Page
$router->get("/venezuela", [VenezuelaController::class, "index"]);

// Vietnam Page
$router->get("/vietnam", [VietnamController::class, "index"]);



// Wales Page
$router->get("/wales", [WalesController::class, "index"]);



// Yemen Page
$router->get("/yemen", [YemenController::class, "index"]);



// Zambia Page
$router->get("/zambia", [ZambiaController::class, "index"]);

// Zimbabwe Page
$router->get("/zimbabwe", [ZimbabweController::class, "index"]);





$result = $router->match($request);

if($result->isFound())
{
    $response = $router->dispatch($request);
}
else
{
    // Execute 404 Not Found Page
    $response = (new ErrorController())->NotFound();
}


// Emit or echo response
$emitter = new SapiEmitter;
$emitter->emit($response);

?>
