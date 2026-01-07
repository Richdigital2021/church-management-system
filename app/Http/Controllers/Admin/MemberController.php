<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Ministry;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with('ministry')->paginate(10);
        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        $ministries = Ministry::all();
        return view('admin.members.create', compact('ministries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:members',
            'phone' => 'nullable|string|max:20',
            'gender' => 'required|in:male,female',
            'date_of_birth' => 'required|date',
            'ministry_id' => 'nullable|exists:ministries,id',
            'address' => 'nullable|string',
        ]);

        Member::create($request->all());

        return redirect()->route('admin.members.index')
            ->with('success', 'Member created successfully.');
    }

    public function show(Member $member)
    {
        $member->load('ministry', 'donations');
        return view('admin.members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        $ministries = Ministry::all();
        return view('admin.members.edit', compact('member', 'ministries'));
    }

    public function update(Request $request, Member $member)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $member->id,
            'phone' => 'nullable|string|max:20',
            'gender' => 'required|in:male,female',
            'date_of_birth' => 'required|date',
            'ministry_id' => 'nullable|exists:ministries,id',
            'address' => 'nullable|string',
        ]);

        $member->update($request->all());

        return redirect()->route('admin.members.index')
            ->with('success', 'Member updated successfully.');
    }

    public function destroy(Member $member)
    {
        $member->delete();

        return redirect()->route('admin.members.index')
            ->with('success', 'Member deleted successfully.');
    }
}
