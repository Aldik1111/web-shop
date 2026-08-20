<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @yield('title')
        </h2>
    </x-slot>

    <div>
    @if(session('success'))
        <div
            x-data="{ show: true }"
            x-show="show"
            x-transition
            class="mb-4 rounded-md bg-green-100 border border-green-300 p-4 text-green-800 flex justify-between items-center"
            role="alert"
        >
            <span>{{ session('success') }}</span>
            <button type="button" @click="show = false" class="text-green-800 font-bold ml-4">
                ×
            </button>
        </div>
    @endif
    </div>

    <div>
        @if(session('error'))
        <div
            x-data="{show:true}"
            x-show="show"
            x-transition
            class="mb-4 rounded=md bg-red-100 border border-red-300 p-4 text-red-800 flex justify-between items-center"
            role="alert"
        >
            <span>{{session('error')}}</span>
            <button type=button @click="show = false" class= "text-red-800 fond-bold ml-4">x</button>
        </div>
        @endif
    </div>

    <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                    @yield('content')
                    
            </div>
        </div>
    </div>
</div>

</x-app-layout>