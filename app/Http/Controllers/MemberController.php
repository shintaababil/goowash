<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Customer;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with('customer')->latest()->paginate(5);
        return view('member.index', compact('members'));
    }

    public function create()
    {
        // optional: hanya tampilkan customer yang BELUM jadi member
        $customers = Customer::doesntHave('member')->get();

        return view('member.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id|unique:members,customer_id',
        ]);

        Member::create([
            'customer_id' => $request->customer_id
        ]);

        return redirect()->route('member.index')
            ->with('success', 'Member berhasil ditambahkan');
    }

    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->route('member.index')
            ->with('success', 'Member berhasil dihapus');
    }
}