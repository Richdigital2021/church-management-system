<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Member;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::with('member')->orderBy('donated_at', 'desc')->paginate(10);
        return view('admin.donations.index', compact('donations'));
    }

    public function create()
    {
        $members = Member::all();
        return view('admin.donations.create', compact('members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'nullable|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'donation_type' => 'required|in:Tithe,Offering,Project',
            'donated_at' => 'required|date',
        ]);

        Donation::create($request->all());

        return redirect()->route('admin.donations.index')
            ->with('success', 'Donation recorded successfully.');
    }

    public function show(Donation $donation)
    {
        $donation->load('member');
        return view('admin.donations.show', compact('donation'));
    }

    public function edit(Donation $donation)
    {
        $members = Member::all();
        return view('admin.donations.edit', compact('donation', 'members'));
    }

    public function update(Request $request, Donation $donation)
    {
        $request->validate([
            'member_id' => 'nullable|exists:members,id',
            'amount' => 'required|numeric|min:0',
            'donation_type' => 'required|in:Tithe,Offering,Project',
            'donated_at' => 'required|date',
        ]);

        $donation->update($request->all());

        return redirect()->route('admin.donations.index')
            ->with('success', 'Donation updated successfully.');
    }

    public function destroy(Donation $donation)
    {
        $donation->delete();

        return redirect()->route('admin.donations.index')
            ->with('success', 'Donation deleted successfully.');
    }
}
