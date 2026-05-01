<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class AgentController extends Controller
{
    /**
     * Display a listing of all agents.
     */
    public function index()
    {
        $agents = User::where('role', 'agent')->paginate(10);
        return view('admin.agents.index', compact('agents'));
    }

    /**
     * Show the form for creating a new agent.
     */
    public function create()
    {
        return view('admin.agents.create');
    }

    /**
     * Store a newly created agent in storage.
     *
     * @throws ValidationException
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $this->buildFullName($validated),
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'agent', // Force agent role
        ]);

        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent created successfully.');
    }

    /**
     * Display the specified agent.
     */
    public function show(User $agent)
    {
        // Only show if the user is an agent
        if (!$agent->isAgent()) {
            abort(404);
        }

        return view('admin.agents.show', compact('agent'));
    }

    /**
     * Show the form for editing the specified agent.
     */
    public function edit(User $agent)
    {
        // Only edit if the user is an agent
        if (!$agent->isAgent()) {
            abort(404);
        }

        $nameParts = $this->extractNameParts($agent->name);

        return view('admin.agents.edit', compact('agent', 'nameParts'));
    }

    /**
     * Update the specified agent in storage.
     *
     * @throws ValidationException
     */
    public function update(Request $request, User $agent)
    {
        // Only update if the user is an agent
        if (!$agent->isAgent()) {
            abort(404);
        }

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $agent->id],
        ]);

        $agent->update([
            'name' => $this->buildFullName($validated),
            'email' => $validated['email'],
        ]);

        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent updated successfully.');
    }

    /**
     * Remove the specified agent from storage.
     */
    public function destroy(User $agent)
    {
        // Only delete if the user is an agent
        if (!$agent->isAgent()) {
            abort(404);
        }

        $name = $agent->name;
        $agent->delete();

        return redirect()->route('admin.agents.index')
            ->with('success', "Agent '{$name}' deleted successfully.");
    }

    protected function buildFullName(array $validated): string
    {
        return collect([
            $validated['first_name'],
            $validated['middle_name'] ?? null,
            $validated['last_name'],
        ])->filter(fn ($value) => filled($value))
            ->implode(' ');
    }

    protected function extractNameParts(string $fullName): array
    {
        $parts = preg_split('/\s+/', trim($fullName)) ?: [];

        if (count($parts) <= 1) {
            return [
                'first_name' => $parts[0] ?? '',
                'middle_name' => '',
                'last_name' => '',
            ];
        }

        if (count($parts) === 2) {
            return [
                'first_name' => $parts[0],
                'middle_name' => '',
                'last_name' => $parts[1],
            ];
        }

        return [
            'first_name' => array_shift($parts),
            'middle_name' => implode(' ', array_slice($parts, 0, -1)),
            'last_name' => end($parts),
        ];
    }
}
