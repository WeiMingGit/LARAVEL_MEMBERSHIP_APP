<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\AddressType;
use App\Models\ReferralHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $members = Member::with('referrer')
            ->search($request->input('search'))
            ->paginate(10);

        return view('members.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $addressTypes = AddressType::active()->get();
        $fromSignup = $request->query('from') === 'signup';
        
        return view('members.create', compact('addressTypes', 'fromSignup'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'username' => 'required|string|unique:members,username|max:255',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,user',
            'referral_code' => 'nullable|string|exists:members,referral_code',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'addresses' => 'required|array|min:1',
            'addresses.*.address_type_id' => 'required|exists:address_types,id',
            'addresses.*.street_address' => 'required|string',
            'addresses.*.city' => 'required|string',
            'addresses.*.postal_code' => 'required|string',
            'addresses.*.country' => 'required|string',
            'proof_of_address' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $data = $request->only(['first_name', 'last_name', 'email', 'phone', 'date_of_birth', 'username', 'role']);
        $data['password'] = $request->password;

        // Handle referral
        $referrer = null;
        if ($request->referral_code) {
            $referrer = Member::where('referral_code', $request->referral_code)->first();
            $data['referred_by_id'] = $referrer->id;
        }

        // Generate referral code
        $data['referral_code'] = Str::random(10);

        // Handle profile image
        if ($request->hasFile('profile_image')) {
            $data['profile_image_path'] = $request->file('profile_image')->store('profile_images', 'public');
        }

        $member = Member::create($data);

        // Create referral history entry when an existing member referred this one
        if ($referrer) {
            ReferralHistory::create([
                'referrer_id' => $referrer->id,
                'referred_member_id' => $member->id,
                'referred_at' => now(),
            ]);
        }

        // Create addresses
        foreach ($request->addresses as $addressData) {
            $member->addresses()->create($addressData);
        }

        // Handle proof of address document
        if ($request->hasFile('proof_of_address')) {
            $file = $request->file('proof_of_address');
            $path = $file->store('documents', 'public');
            $member->documents()->create([
                'name' => 'Proof of Address',
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        $fromSignup = $request->input('from') === 'signup';

        if ($fromSignup) {
            // Auto-login the newly created member only when this is a signup flow.
            session(['member_id' => $member->id, 'member' => $member]);
            return redirect()->route('welcome')->with('success', 'Account created successfully! Welcome!');
        }

        return redirect()->route('members.index')->with('success', 'Member created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        $member->load(['addresses.addressType', 'documents', 'referrer', 'referrals']);
        $referralTree = $this->buildReferralTree($member);
        return view('members.show', compact('member', 'referralTree'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        $member->load('addresses');
        $addressTypes = AddressType::active()->get();
        return view('members.edit', compact('member', 'addressTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $member->id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'username' => 'required|string|unique:members,username,' . $member->id . '|max:255',
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,user',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'addresses' => 'required|array|min:1',
            'addresses.*.address_type_id' => 'required|exists:address_types,id',
            'addresses.*.street_address' => 'required|string',
            'addresses.*.city' => 'required|string',
            'addresses.*.postal_code' => 'required|string',
            'addresses.*.country' => 'required|string',
            'proof_of_address' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $data = $request->only(['first_name', 'last_name', 'email', 'phone', 'date_of_birth', 'username', 'role']);

        // Handle password update only if provided
        if ($request->filled('password')) {
            $data['password'] = $request->password;
        }

        // Handle profile image
        if ($request->hasFile('profile_image')) {
            if ($member->profile_image_path) {
                Storage::disk('public')->delete($member->profile_image_path);
            }
            $data['profile_image_path'] = $request->file('profile_image')->store('profile_images', 'public');
        }

        $member->update($data);

        // Update addresses
        $member->addresses()->delete(); // Simple delete and recreate
        foreach ($request->addresses as $addressData) {
            $member->addresses()->create($addressData);
        }

        // Handle proof of address document
        if ($request->hasFile('proof_of_address')) {
            // Delete old proof if exists
            $oldProof = $member->documents()->where('name', 'Proof of Address')->first();
            if ($oldProof) {
                Storage::disk('public')->delete($oldProof->file_path);
                $oldProof->delete();
            }
            $file = $request->file('proof_of_address');
            $path = $file->store('documents', 'public');
            $member->documents()->create([
                'name' => 'Proof of Address',
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        return redirect()->route('members.show', $member)->with('success', 'Member updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        // Delete files
        if ($member->profile_image_path) {
            Storage::disk('public')->delete($member->profile_image_path);
        }
        foreach ($member->documents as $doc) {
            Storage::disk('public')->delete($doc->file_path);
        }

        $member->delete();

        return redirect()->route('members.index')->with('success', 'Member deleted successfully.');
    }

    private function buildReferralTree(Member $member, $level = 0)
    {
        $tree = [];
        foreach ($member->referrals as $referral) {
            $tree[] = [
                'member' => $referral,
                'level' => $level + 1,
                'children' => $this->buildReferralTree($referral, $level + 1),
            ];
        }
        return $tree;
    }
}
