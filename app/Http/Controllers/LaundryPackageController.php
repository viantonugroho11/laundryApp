<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaundryPackageRequest;
use App\Http\Requests\UpdateLaundryPackageRequest;
use App\Models\LaundryPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LaundryPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
	public function index(): View
    {
		$laundryPackages = LaundryPackage::latest()->paginate(10);

		return view('backend.laundry_packages.index', compact('laundryPackages'));
    }

    /**
     * Show the form for creating a new resource.
     */
	public function create(): View
    {
		return view('backend.laundry_packages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
	public function store(StoreLaundryPackageRequest $request): RedirectResponse
    {
		$data = $request->validated();
		$data['is_active'] = $request->boolean('is_active');

		$laundryPackage = LaundryPackage::create($data);

		return redirect()
			->route('backend.laundry-packages.index')
			->with('success', 'Laundry package berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
	public function show(LaundryPackage $laundryPackage): View
    {
		return view('backend.laundry_packages.show', compact('laundryPackage'));
    }

    /**
     * Show the form for editing the specified resource.
     */
	public function edit(LaundryPackage $laundryPackage): View
    {
		return view('backend.laundry_packages.edit', compact('laundryPackage'));
    }

    /**
     * Update the specified resource in storage.
     */
	public function update(UpdateLaundryPackageRequest $request, LaundryPackage $laundryPackage): RedirectResponse
    {
		$data = $request->validated();
		$data['is_active'] = $request->boolean('is_active');

		$laundryPackage->update($data);

		return redirect()
			->route('backend.laundry-packages.index')
			->with('success', 'Laundry package berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
	public function destroy(LaundryPackage $laundryPackage): RedirectResponse
    {
		$laundryPackage->delete();

		return redirect()
			->route('backend.laundry-packages.index')
			->with('success', 'Laundry package berhasil dihapus.');
    }
}
