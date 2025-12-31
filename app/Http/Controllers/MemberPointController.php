<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberPointRequest;
use App\Http\Requests\UpdateMemberPointRequest;
use App\Models\MemberPoint;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberPointController extends Controller
{
    /**
     * Display a listing of the resource.
     */
	public function index(): View
    {
		$memberPoints = MemberPoint::with('user')->latest()->paginate(10);
		return view('backend.member_points.index', compact('memberPoints'));
    }

    /**
     * Show the form for creating a new resource.
     */
	public function create(): View
    {
		$users = User::orderBy('name')->get();
		return view('backend.member_points.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
	public function store(StoreMemberPointRequest $request): RedirectResponse
    {
		MemberPoint::create($request->validated());

		return redirect()
			->route('backend.member-points.index')
			->with('success', 'Member point berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
	public function show(MemberPoint $memberPoint): View
    {
		$memberPoint->load([
			'user',
			'memberPointHistories' => fn ($query) => $query->latest(),
		]);
		return view('backend.member_points.show', compact('memberPoint'));
    }

    /**
     * Show the form for editing the specified resource.
     */
	public function edit(MemberPoint $memberPoint): View
    {
		$users = User::orderBy('name')->get();
		return view('backend.member_points.edit', compact('memberPoint', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
	public function update(UpdateMemberPointRequest $request, MemberPoint $memberPoint): RedirectResponse
    {
		$memberPoint->update($request->validated());

		return redirect()
			->route('backend.member-points.index')
			->with('success', 'Member point berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
	public function destroy(MemberPoint $memberPoint): RedirectResponse
    {
		$memberPoint->delete();

		return redirect()
			->route('backend.member-points.index')
			->with('success', 'Member point berhasil dihapus.');
    }
}
