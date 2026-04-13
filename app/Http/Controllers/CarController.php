<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\CarFeature;
use App\Models\CarModel;
use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CarController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['maker', 'min_price', 'max_price', 'location']);

        $carsQuery = Car::query()
            ->with(['carModel.maker', 'carType', 'fuelType', 'city.state', 'primaryImage'])
            ->filter($filters);

        if (auth()->check()) {
            $carsQuery->withExists([
                'favoritedBy as is_favorited' => fn ($query) => $query->where('user_id', auth()->id()),
            ]);
        }

        $cars = $carsQuery
            ->latest()
            ->paginate($request->routeIs('admin.cars.index') ? 10 : 9)
            ->withQueryString();

        $makers = Maker::query()
            ->orderBy('name')
            ->pluck('name');

        $view = $request->routeIs('admin.cars.index') ? 'admin.index' : 'home';

        return view($view, [
            'cars' => $cars,
            'makers' => $makers,
            'filters' => $filters,
        ]);
    }

    public function show(int $id): View
    {
        $car = Car::query()
            ->with(['carModel.maker', 'carType', 'fuelType', 'city.state', 'images', 'carFeature'])
            ->findOrFail($id);

        $comments = $car->comments()
            ->with('user')
            ->paginate(5)
            ->withQueryString();

        $isFavorited = auth()->check()
            ? $car->favoritedBy()->where('user_id', auth()->id())->exists()
            : false;

        return view('car.show', compact('car', 'comments', 'isFavorited'));
    }

    public function create(): View
    {
        return view('admin.create', $this->formOptions());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCar($request);

        DB::transaction(function () use ($validated, $request): void {
            [, $carModelId] = $this->resolveMakerAndModel($validated);

            $car = Car::create(array_merge(
                $this->extractCarData($validated),
                [
                    'car_model_id' => $carModelId,
                ]
            ));

            $this->syncFeatures($car, $validated);
            $this->syncImages($car, $request, true);
        });

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Car added successfully.');
    }

    public function edit(int $id): View
    {
        $car = Car::query()
            ->with(['carModel.maker', 'carType', 'fuelType', 'city.state', 'images', 'carFeature'])
            ->findOrFail($id);

        return view('admin.edit', [
            'car' => $car,
            ...$this->formOptions(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $car = Car::query()->with(['images', 'carFeature'])->findOrFail($id);
        $validated = $this->validateCar($request, $car->id);

        DB::transaction(function () use ($car, $validated, $request): void {
            [, $carModelId] = $this->resolveMakerAndModel($validated);

            $car->update(array_merge(
                $this->extractCarData($validated),
                [
                    'car_model_id' => $carModelId,
                ]
            ));

            $this->syncFeatures($car, $validated);
            $this->syncImages($car, $request, false);
        });

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Car updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $car = Car::query()->with('images')->findOrFail($id);

        foreach ($car->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $car->delete();

        return redirect()
            ->route('admin.cars.index')
            ->with('success', 'Car deleted successfully.');
    }

    protected function validateCar(Request $request, ?int $carId = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'maker_id' => ['nullable', 'integer', 'exists:makers,id'],
            'car_model_id' => ['nullable', 'integer', 'exists:car_models,id'],
            'custom_maker_name' => ['nullable', 'string', 'max:120'],
            'custom_model_name' => ['nullable', 'string', 'max:120'],
            'car_type_id' => ['required', 'integer', 'exists:car_types,id'],
            'fuel_type_id' => ['required', 'integer', 'exists:fuel_types,id'],
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'city_id' => ['required', 'integer', 'exists:cities,id'],
            'year' => ['required', 'integer', 'digits:4', 'min:1900', 'max:'.(date('Y') + 1)],
            'price' => ['required', 'numeric', 'min:0'],
            'mileage' => ['required', 'integer', 'min:0'],
            'transmission' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string'],
            'availability_status' => ['required', Rule::in(['available', 'sold'])],
            'images' => [$carId ? 'nullable' : 'required', 'array', $carId ? 'min:0' : 'min:1'],
            'images.*' => [$carId ? 'nullable' : 'required', 'image', 'max:4096'],
            'primary_image_index' => ['nullable', 'integer', 'min:0'],
            'current_primary_image_id' => [
                'nullable',
                'integer',
                Rule::exists('car_images', 'id')->where(fn ($query) => $query->where('car_id', $carId)),
            ],
            'feature_abs' => ['nullable', 'boolean'],
            'feature_air_conditioning' => ['nullable', 'boolean'],
            'feature_power_windows' => ['nullable', 'boolean'],
            'feature_power_door_locks' => ['nullable', 'boolean'],
            'feature_cruise_control' => ['nullable', 'boolean'],
            'feature_bluetooth_connectivity' => ['nullable', 'boolean'],
            'feature_remote_start' => ['nullable', 'boolean'],
            'feature_gps_navigation' => ['nullable', 'boolean'],
            'feature_heated_seats' => ['nullable', 'boolean'],
            'feature_climate_control' => ['nullable', 'boolean'],
            'feature_rear_parking_sensors' => ['nullable', 'boolean'],
            'feature_leather_seats' => ['nullable', 'boolean'],
        ]);

        $validated['custom_maker_name'] = isset($validated['custom_maker_name'])
            ? trim($validated['custom_maker_name'])
            : null;
        $validated['custom_model_name'] = isset($validated['custom_model_name'])
            ? trim($validated['custom_model_name'])
            : null;

        $usingCustomMaker = ! empty($validated['custom_maker_name']);
        $usingCustomModel = ! empty($validated['custom_model_name']);

        if (! ($validated['maker_id'] ?? null) && ! $usingCustomMaker) {
            throw ValidationException::withMessages([
                'maker_id' => 'Select an existing brand or enter a custom brand.',
            ]);
        }

        if (($validated['car_model_id'] ?? null) && $usingCustomMaker) {
            throw ValidationException::withMessages([
                'car_model_id' => 'Use a custom model when adding a custom brand.',
            ]);
        }

        if (! ($validated['car_model_id'] ?? null) && ! $usingCustomModel) {
            throw ValidationException::withMessages([
                'car_model_id' => 'Select an existing model or enter a custom model.',
            ]);
        }

        if (($validated['car_model_id'] ?? null) && ($validated['maker_id'] ?? null) && CarModel::query()
            ->whereKey($validated['car_model_id'])
            ->where('maker_id', $validated['maker_id'])
            ->doesntExist()) {
            throw ValidationException::withMessages([
                'car_model_id' => 'The selected model does not belong to the selected maker.',
            ]);
        }

        if (City::query()
            ->whereKey($validated['city_id'])
            ->where('state_id', $validated['state_id'])
            ->doesntExist()) {
            throw ValidationException::withMessages([
                'city_id' => 'The selected city does not belong to the selected state.',
            ]);
        }

        return $validated;
    }

    protected function formOptions(): array
    {
        return [
            'makers' => Maker::query()->orderBy('name')->get(),
            'models' => CarModel::query()->with('maker')->orderBy('name')->get(),
            'carTypes' => CarType::query()->orderBy('name')->get(),
            'fuelTypes' => FuelType::query()->orderBy('name')->get(),
            'states' => State::query()->orderBy('name')->get(),
            'cities' => City::query()->with('state')->orderBy('name')->get(),
        ];
    }

    protected function extractCarData(array $validated): array
    {
        return collect($validated)
            ->except([
                'maker_id',
                'custom_maker_name',
                'state_id',
                'custom_model_name',
                'images',
                'primary_image_index',
                'current_primary_image_id',
                ...array_map(fn (string $key) => 'feature_'.$key, array_keys(CarFeature::LABELS)),
            ])
            ->all();
    }

    protected function resolveMakerAndModel(array $validated): array
    {
        $maker = ! empty($validated['custom_maker_name'])
            ? Maker::query()->firstOrCreate(['name' => $validated['custom_maker_name']])
            : Maker::query()->findOrFail($validated['maker_id']);

        $carModel = ! empty($validated['custom_model_name'])
            ? CarModel::query()->firstOrCreate([
                'maker_id' => $maker->id,
                'name' => $validated['custom_model_name'],
            ])
            : CarModel::query()->findOrFail($validated['car_model_id']);

        return [$maker->id, $carModel->id];
    }

    protected function syncFeatures(Car $car, array $validated): void
    {
        $payload = collect(CarFeature::LABELS)
            ->keys()
            ->mapWithKeys(fn (string $key) => [$key => (bool) ($validated['feature_'.$key] ?? false)])
            ->all();

        $car->carFeature()->updateOrCreate(
            ['car_id' => $car->id],
            $payload
        );
    }

    protected function syncImages(Car $car, Request $request, bool $required): void
    {
        if (! $request->hasFile('images')) {
            if ($request->filled('current_primary_image_id') && $car->images()->exists()) {
                $this->setExistingPrimaryImage($car, (int) $request->input('current_primary_image_id'));
            }

            if ($required && $car->images()->doesntExist()) {
                throw ValidationException::withMessages([
                    'images' => 'At least one image is required.',
                ]);
            }

            return;
        }

        foreach ($car->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $car->images()->delete();

        $uploadedImages = array_values($request->file('images'));
        $primaryIndex = $this->resolvePrimaryImageIndex($request, count($uploadedImages));

        foreach ($uploadedImages as $index => $image) {
            $car->images()->create([
                'path' => $image->store('cars', 'public'),
                'is_primary' => $index === $primaryIndex,
                'sort_order' => $index,
            ]);
        }
    }

    protected function resolvePrimaryImageIndex(Request $request, int $imageCount): int
    {
        $primaryIndex = (int) $request->input('primary_image_index', 0);

        if ($primaryIndex < 0 || $primaryIndex >= $imageCount) {
            throw ValidationException::withMessages([
                'primary_image_index' => 'The selected primary image position is invalid for the uploaded files.',
            ]);
        }

        return $primaryIndex;
    }

    protected function setExistingPrimaryImage(Car $car, int $imageId): void
    {
        if (! $car->images->contains('id', $imageId)) {
            throw ValidationException::withMessages([
                'current_primary_image_id' => 'The selected primary image does not belong to this car.',
            ]);
        }

        $car->images()->update(['is_primary' => false]);
        $car->images()->whereKey($imageId)->update(['is_primary' => true]);
    }
}
