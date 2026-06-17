@include('shared.show', ['heading' => $vendor->name, 'fields' => ['Category' => $vendor->category, 'Email' => $vendor->email, 'Phone' => $vendor->phone, 'Status' => $vendor->status]])
