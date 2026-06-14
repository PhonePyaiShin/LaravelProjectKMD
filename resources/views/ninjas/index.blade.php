<x-layout>
    <h2 class="fs-5 text-danger mb-4 text-center">Currently Available Ninjas</h2>

    <ul class="list-unstyled">
        @foreach ($ninjas as $ninja)
            <li class="mb-3">
                <x-card :highlight="$ninja['skill'] > 70">
                    <div>
                        <h3 class="fs-6 mb-0">{{ $ninja['name'] }}</h3>
                        <p>{{ $ninja->dojo->name }}</p>
                    </div>

                    <x-slot name="buttons">
                        <a href="{{ route('ninjas.show', $ninja->id) }}" class="btn btn-danger btn-sm">
                            View Details
                        </a>
                        <a href="{{ route('ninjas.edit', $ninja->id) }}" class="btn btn-danger btn-sm">
                            Edit
                        </a>
                    </x-slot>
                </x-card>
            </li>
        @endforeach
    </ul>

    {{ $ninjas->links() }}
</x-layout>
