<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Models\Client;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    public function index(): View
    {
        $clients = Client::ordered()->get();

        return view('backend.clients.index', compact('clients'));
    }

    public function store(StoreClientRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= Client::max('sort_order') + 1;

        if ($request->hasFile('logo')) {
            $data['logo'] = 'storage/'.$request->file('logo')->store('clients', 'public');
        }

        Client::create($data);

        return back()->with('success', 'Client added successfully!');
    }

    public function update(UpdateClientRequest $request, Client $client): RedirectResponse
    {
        $data = $request->safe()->except('logo');
        $data['sort_order'] ??= $client->sort_order;

        if ($request->hasFile('logo')) {
            if ($client->logo) {
                Storage::disk('public')->delete(Str::after($client->logo, 'storage/'));
            }

            $data['logo'] = 'storage/'.$request->file('logo')->store('clients', 'public');
        }

        $client->update($data);

        return back()->with('success', 'Client updated successfully!');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $client->delete();

        return back()->with('success', 'Client deleted successfully!');
    }
}
