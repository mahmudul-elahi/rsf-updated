<?php

namespace App\Services\Backend;

use App\Actions\Backend\StoreUploadedImage;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;

class ProfileService
{
    public function __construct(
        private readonly StoreUploadedImage $storeUploadedImage,
        private readonly ImageService $imageService,
    ) {}

    /**
     * @return Collection<int, Model>
     */
    public function passkeys(User $user): Collection
    {
        return $user->passkeys()->latest()->get();
    }

    /**
     * Unlike other images, avatars are stored without the "storage/" prefix.
     */
    public function updateInfo(User $user, string $name, ?UploadedFile $avatar): void
    {
        $user->name = $name;

        if ($avatar instanceof UploadedFile) {
            $path = $this->storeUploadedImage->handle($avatar, 'avatars');
            $this->imageService->delete($user->avatar);
            $user->avatar = $path;
        }

        $user->save();
    }

    /**
     * A new address has to be verified again.
     */
    public function updateEmail(User $user, string $email): void
    {
        $user->email = $email;
        $user->email_verified_at = null;
        $user->save();
    }
}
