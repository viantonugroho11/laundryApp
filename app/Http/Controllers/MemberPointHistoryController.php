<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberPointHistoryRequest;
use App\Http\Requests\UpdateMemberPointHistoryRequest;
use App\Models\MemberPointHistory;
use App\Models\MemberPoint;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MemberPointHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
	public function index(): View
    {
		$memberPointHistories = MemberPointHistory::with('memberPoint')->latest()->paginate(10);
		return view('backend.member_point_histories.index', compact('memberPointHistories'));
    }

    /**
     * Show the form for creating a new resource.
     */
	public function create(): View
    {
		$memberPoints = MemberPoint::with('user')->latest()->get();
		return view('backend.member_point_histories.create', compact('memberPoints'));
    }

    /**
     * Store a newly created resource in storage.
     */
	public function store(StoreMemberPointHistoryRequest $request): RedirectResponse
    {
		MemberPointHistory::create($request->validated());

		return redirect()
			->route('backend.member-point-histories.index')
			->with('success', 'Riwayat poin member berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
	public function show(MemberPointHistory $memberPointHistory): View
    {
		$memberPointHistory->load('memberPoint');
		return view('backend.member_point_histories.show', compact('memberPointHistory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
	public function edit(MemberPointHistory $memberPointHistory): View
    {
		$memberPoints = MemberPoint::with('user')->latest()->get();
		return view('backend.member_point_histories.edit', compact('memberPointHistory', 'memberPoints'));
    }

    /**
     * Update the specified resource in storage.
     */
	public function update(UpdateMemberPointHistoryRequest $request, MemberPointHistory $memberPointHistory): RedirectResponse
    {
		$memberPointHistory->update($request->validated());

		return redirect()
			->route('backend.member-point-histories.index')
			->with('success', 'Riwayat poin member berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
	public function destroy(MemberPointHistory $memberPointHistory): RedirectResponse
    {
		$memberPointHistory->delete();

		return redirect()
			->route('backend.member-point-histories.index')
			->with('success', 'Riwayat poin member berhasil dihapus.');
    }
}
