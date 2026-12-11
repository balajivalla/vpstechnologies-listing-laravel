<x-vendor-layout>
<h4 class="mb-4">Booking Messages</h4>

@foreach($messages as $msg)

    <!-- USER MESSAGE -->
    <div class="card mb-3">
        <div class="card-body">
            <strong>{{ $msg->user->name }}</strong>
            <small class="text-muted">
                ({{ $msg->email }} | {{ $msg->phone }})
            </small>

            <p class="mt-2">{{ $msg->message }}</p>

            <small class="text-muted">
                {{ $msg->created_at->format('d M Y h:i A') }}
            </small>
        </div>
    </div>

    <!-- REPLIES -->
    @foreach($msg->replies as $reply)
        {{-- $reply --}}
        <div class="card {{ $reply->sender_id === auth()->id() ? 'ms-5' : 'me-5 bg-light' }} mb-2">
            <div class="card-body py-2">
                <strong>{{ $reply->sender->name }}</strong>
                <p class="mb-1">{{ $reply->message }}</p>
                <small class="text-muted">
                    {{ $reply->created_at->format('d M Y h:i A') }}
                </small>
            </div>
        </div>
    @endforeach

    <!-- REPLY FORM -->
    <form method="POST"
          action="{{ route('vendor.messages.reply', $msg->id) }}"
          class="ms-5 mt-2">
        @csrf

        <div class="input-group">
            <input type="text"
                   name="message"
                   class="form-control"
                   placeholder="Reply to customer..."
                   required>
            <button class="btn btn-primary">Send</button>
        </div>
    </form>

@endforeach
</x-vendor-layout>