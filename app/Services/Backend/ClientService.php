<?php

namespace App\Services\Backend;

use App\Models\Client;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

class ClientService
{
    private const string LOGO_DIRECTORY = 'clients';

    public function __construct(private readonly ImageService $imageService) {}

    /**
     * @return Collection<int, Client>
     */
    public function all(): Collection
    {
        return Client::ordered()->get();
    }

    /**
     * A client without a chosen position goes last.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Client
    {
        $logo = Arr::pull($data, 'logo');
        $data['sort_order'] ??= Client::max('sort_order') + 1;

        if ($logo instanceof UploadedFile) {
            $data['logo'] = $this->imageService->store($logo, self::LOGO_DIRECTORY);
        }

        return Client::create($data);
    }

    /**
     * Without a new logo the client keeps the current one.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Client $client, array $data): void
    {
        $logo = Arr::pull($data, 'logo');
        $data['sort_order'] ??= $client->sort_order;

        if ($logo instanceof UploadedFile) {
            $data['logo'] = $this->imageService->replace($client->logo, $logo, self::LOGO_DIRECTORY);
        }

        $client->update($data);
    }

    public function delete(Client $client): void
    {
        $client->delete();
    }
}
