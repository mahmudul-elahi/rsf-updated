<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Http\Requests\UpdateClientVisibilityRequest;
use App\Models\Client;
use App\Services\Backend\ClientService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ClientController extends Controller
{
    public function __construct(private readonly ClientService $clientService) {}

    public function index(): View
    {
        return view('backend.clients.index', [
            'clients' => $this->clientService->all(),
            'areLogosVisible' => $this->clientService->areLogosVisible(),
        ]);
    }

    public function updateVisibility(UpdateClientVisibilityRequest $request): RedirectResponse
    {
        $isVisible = $request->boolean('is_visible');

        $this->clientService->setLogosVisible($isVisible);

        return back()->with('success', $isVisible ? 'Client logos are now shown on the website.' : 'Client logos are now hidden from the website.');
    }

    public function store(StoreClientRequest $request): RedirectResponse
    {
        $this->clientService->create($request->validated());

        return back()->with('success', 'Client added successfully!');
    }

    public function update(UpdateClientRequest $request, Client $client): RedirectResponse
    {
        $this->clientService->update($client, $request->validated());

        return back()->with('success', 'Client updated successfully!');
    }

    public function destroy(Client $client): RedirectResponse
    {
        $this->clientService->delete($client);

        return back()->with('success', 'Client deleted successfully!');
    }
}
