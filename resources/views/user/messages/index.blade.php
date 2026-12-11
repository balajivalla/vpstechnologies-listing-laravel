<x-user-layout>
    @foreach($appointments as $a)
        <div class="card mb-2">
            <div class="card-body d-flex justify-content-between align-items-center">

                <div>
                    <strong>{{ $a->vendor->name }}</strong><br>
                    <small>{{ $a->listing?->custom_service_name ?? 'Service' }}</small><br>
                    <small>{{ \Carbon\Carbon::parse($a->start_date)->format('d F Y') }}</small>
                </div>

                <a href="{{ route('user.messages.show', $a->uid) }}"
                class="btn btn-outline-primary position-relative">

                    Messages

                    @if($a->unread_messages_count > 0)
                        <span class="badge bg-danger position-absolute top-0 start-100 translate-middle">
                            {{ $a->unread_messages_count }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    @endforeach
</x-user-layout>