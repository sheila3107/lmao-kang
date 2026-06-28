<?php
namespace App\Http\Controllers;

use App\Services\LogicLandingPage;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    protected $landingLogic;

    // Inject Class Logic ke dalam Controller
    public function __construct(LogicLandingPage $landingLogic)
    {
        $this->landingLogic = $landingLogic;
    }

    public function __invoke()
    {
        // Memanggil logika terpisah
        $data = $this->landingLogic->getSchemaData();

        // Mengirimkan data bersih ke view
        return view('landingpage', $data);
    }
}
