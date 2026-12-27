<?php

namespace App\Services\Backend;

use App\Models\Client;
use App\Models\Setting;
use App\View\SiteSettings;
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

    public function areLogosVisible(): bool
    {
        return SiteSettings::showsClientLogos();
    }

    /**
     * Shows or hides every client and partner logo on the website, without changing the clients themselves.
     */
    public function setLogosVisible(bool $isVisible): void
    {
        Setting::updateOrCreate(
            ['key' => SiteSettings::CLIENT_LOGOS_SETTING],
            ['value' => $isVisible ? '1' : '0'],
        );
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
