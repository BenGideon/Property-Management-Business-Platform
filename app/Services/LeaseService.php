<?php

namespace App\Services;

use App\Enums\LeaseStatus;
use App\Enums\UnitStatus;
use App\Models\Lease;
use App\Models\Unit;
use App\Services\Concerns\WritesAuditLogs;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LeaseService
{
    use WritesAuditLogs;

    public function create(array $data): Lease
    {
        return DB::transaction(function () use ($data): Lease {
            $unit = Unit::lockForUpdate()->findOrFail($data['unit_id']);

            if ($unit->status === UnitStatus::Occupied) {
                throw new InvalidArgumentException('Unit is already occupied.');
            }

            $lease = Lease::create($data + ['status' => LeaseStatus::Active]);
            $unit->update(['status' => UnitStatus::Occupied]);

            $this->audit('lease.created', $lease, "Lease #{$lease->id} created. Unit #{$unit->id} marked occupied.");

            return $lease->refresh();
        });
    }

    public function terminate(Lease $lease): Lease
    {
        return DB::transaction(function () use ($lease): Lease {
            $lease->update(['status' => LeaseStatus::Terminated]);
            $lease->unit()->update(['status' => UnitStatus::Vacant]);

            $this->audit('lease.terminated', $lease, "Lease #{$lease->id} terminated. Unit #{$lease->unit_id} marked vacant.");

            return $lease->refresh();
        });
    }

    public function expire(Lease $lease): Lease
    {
        return DB::transaction(function () use ($lease): Lease {
            $lease->update(['status' => LeaseStatus::Expired]);
            $lease->unit()->update(['status' => UnitStatus::Vacant]);

            $this->audit('lease.expired', $lease, "Lease #{$lease->id} expired. Unit #{$lease->unit_id} marked vacant.");

            return $lease->refresh();
        });
    }

    public function expireAll(): void
    {
        Lease::query()
            ->where('status', LeaseStatus::Active)
            ->whereDate('lease_end', '<', now()->toDateString())
            ->each(fn (Lease $lease) => $this->expire($lease));
    }
}
