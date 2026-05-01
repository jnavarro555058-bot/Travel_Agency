<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class CustomerPackageController extends Controller
{
    public function index()
    {
        $packages = Package::paginate(10);
        return view('customer.packages.index', compact('packages'));
    }

    public function show(Package $package)
    {
        return view('customer.packages.show', compact('package'));
    }
}
