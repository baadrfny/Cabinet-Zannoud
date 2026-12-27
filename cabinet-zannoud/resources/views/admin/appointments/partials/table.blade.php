@php
    $emptyTitle = $emptyTitle ?? 'Aucune demande de rendez-vous';
    $emptyText = $emptyText ?? 'Les nouvelles demandes envoyées depuis le site apparaîtront ici.';
    $emptyIcon = $emptyIcon ?? 'calendar';
@endphp

<div id="{{ $sectionId }}" data-appointment-table="{{ $sectionId }}" class="card overflow-hidden">
    <div class="flex flex-col gap-2 border-b border-slate-100 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-bold text-slate-900">{{ $title }}</h2>
            <p class="mt-0.5 text-xs text-slate-500">{{ $appointments->total() }} demande(s) affichée(s)</p>
        </div>
        @if ($appointments->hasPages())
            <span class="text-xs font-semibold text-slate-500">Page {{ $appointments->currentPage() }} / {{ $appointments->lastPage() }}</span>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50/70 text-start text-xs font-bold tracking-wide text-slate-500 uppercase">
                <tr>
                    <th scope="col" class="px-5 py-3.5 text-start">Patient</th>
                    <th scope="col" class="px-5 py-3.5 text-start">Code de suivi</th>
                    <th scope="col" class="px-5 py-3.5 text-start">Date &amp; heure</th>
                    <th scope="col" class="px-5 py-3.5 text-start">Type de visite</th>
                    <th scope="col" class="px-5 py-3.5 text-start">Mutuelle</th>
                    <th scope="col" class="px-5 py-3.5 text-start">Statut</th>
                    <th scope="col" class="px-5 py-3.5 text-start">Reçue le</th>
                    <th scope="col" class="px-5 py-3.5 text-end">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($appointments as $appointment)
                    @php
                        $badgeClass = match ($appointment->status) {
                            \App\Enums\AppointmentStatus::Pending => 'badge-pending',
                            \App\Enums\AppointmentStatus::Accepted => 'badge-accepted',
                            \App\Enums\AppointmentStatus::Refused => 'badge-refused',
                        };
                        $whatsappLabel = match ($appointment->status) {
                            \App\Enums\AppointmentStatus::Accepted => 'Confirmer sur WhatsApp',
                            \App\Enums\AppointmentStatus::Refused => 'Notifier sur WhatsApp',
                            \App\Enums\AppointmentStatus::Pending => 'Contacter sur WhatsApp',
                        };
                        $drawerData = [
                            'id' => $appointment->id,
                            'tracking_code' => $appointment->tracking_code,
                            'name' => $appointment->full_name,
                            'phone' => $appointment->phone,
                            'email' => $appointment->email,
                            'date' => $appointment->appointment_date->translatedFormat('l d F Y'),
                            'time' => $appointment->appointment_time,
                            'visit_type' => $appointment->visit_type->label(),
                            'insurance' => $appointment->insurance->label(),
                            'reason' => $appointment->reason,
                            'status' => $appointment->status->value,
                            'status_label' => $appointment->status->label(),
                            'doctor_note' => $appointment->doctor_note,
                            'created_at' => $appointment->created_at->format('d/m/Y H:i'),
                            'locale' => strtoupper($appointment->locale),
                            'whatsapp_url' => $appointment->whatsappUrl(),
                            'whatsapp_label' => $whatsappLabel,
                            'update_url' => route('admin.appointments.updateStatus', $appointment),
                            'delete_url' => route('admin.appointments.destroy', $appointment),
                        ];
                    @endphp

                    <tr data-appointment="{{ json_encode($drawerData, JSON_UNESCAPED_UNICODE) }}" tabindex="0"
                        class="cursor-pointer transition hover:bg-slate-50/80 focus:bg-medical-50/60 focus:outline-none">
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class="grid size-9 shrink-0 place-items-center rounded-full bg-medical-50 text-xs font-extrabold text-medical-700">
                                    {{ mb_strtoupper(mb_substr($appointment->full_name, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate font-bold text-slate-900">{{ $appointment->full_name }}</p>
                                    <p class="text-xs text-slate-500" dir="ltr">{{ $appointment->phone }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <p class="font-mono text-xs font-bold whitespace-nowrap text-medical-700" dir="ltr">{{ $appointment->tracking_code }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <p class="whitespace-nowrap font-semibold text-slate-800">{{ $appointment->appointment_date->translatedFormat('d M Y') }}</p>
                            <p class="mt-0.5 text-xs text-slate-500" dir="ltr">{{ $appointment->appointment_time }}</p>
                        </td>
                        <td class="px-5 py-4">
                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold whitespace-nowrap text-slate-700">{{ $appointment->visit_type->label() }}</span>
                        </td>
                        <td class="px-5 py-4 whitespace-nowrap text-slate-600">{{ $appointment->insurance->label() }}</td>
                        <td class="px-5 py-4">
                            <span class="badge {{ $badgeClass }}">{{ $appointment->status->label() }}</span>
                        </td>
                        <td class="px-5 py-4 text-xs whitespace-nowrap text-slate-500">{{ $appointment->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-5 py-4">
                            <div class="flex items-center justify-end gap-1.5">
                                <button type="button" class="rounded-lg px-2.5 py-1.5 text-xs font-bold text-medical-700 transition hover:bg-medical-50">Voir</button>
                                <a href="{{ $appointment->whatsappUrl() }}" target="_blank" rel="noopener"
                                   title="{{ $whatsappLabel }}" aria-label="{{ $whatsappLabel }}"
                                   class="grid size-8 place-items-center rounded-lg text-[#25D366] transition hover:bg-emerald-50">
                                    <x-icon name="whatsapp" class="size-4" />
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-5 py-16 text-center">
                            <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-slate-100 text-slate-400">
                                <x-icon :name="$emptyIcon" class="size-6" />
                            </span>
                            <p class="mt-3 text-sm font-bold text-slate-700">{{ $emptyTitle }}</p>
                            <p class="mt-1 text-xs text-slate-500">
                                @if ($search !== '')
                                    Aucune demande ne correspond à votre recherche.
                                @else
                                    {{ $emptyText }}
                                @endif
                            </p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($appointments->hasPages())
        <div class="border-t border-slate-100 px-5 py-4">
            {{ $appointments->links() }}
        </div>
    @endif
</div>
