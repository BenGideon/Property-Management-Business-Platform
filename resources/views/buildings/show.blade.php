@include('shared.show', ['heading' => $building->name, 'fields' => ['Property' => $building->property?->name, 'Address' => $building->address, 'Status' => $building->status]])
