<?php

namespace App\Http\Controllers\Search;

use App\Helpers\TypedRouting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

#[TypedRouting]
class OpenSearchDescriptionController extends Controller
{

	public function __construct()
	{
		$this->anonymous(['index']);
	}

	public function getIndex(): Response
	{
		return response()
			->view('search/opensearchdescription', [])
			->header('Content-Type', 'application/opensearchdescription+xml');
	}
}
