@include('shared.show', ['heading' => $resident->full_name, 'fields' => ['Email' => $resident->email, 'Phone' => $resident->phone, 'Emergency Contact' => $resident->emergency_contact]])
