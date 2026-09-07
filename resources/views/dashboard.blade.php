<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

        
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dashboard-panel">
                    @if(auth()->user()?->isStore())

                    <p class="dashboard-action-row"><a href="{{ route('item.create')}}" class="dashboard_button">Create new item</a></p>
                    <br/>
                    <p class="dashboard-action-row"><a href="{{ route('item.my')}}" class="dashboard_button">My items</a></p>
                    @endif
                    <br/>
                    <p class="dashboard-action-row"><a href="{{ route('transactions.history')}}" class="dashboard_button">history</a></p>
                    <p class="dashboard-action-row"><a href="{{ route('transactions.deposit')}}" class="dashboard_button">deposit</a></p>
                </div>
            </div>
        </div>
    </div>



</x-app-layout>
