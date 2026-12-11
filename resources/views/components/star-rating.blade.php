@props(['rating'])

@php
    // Clamp rating between 0 and 5
    $rating = max(0, min(5, $rating));

    // Convert rating to percentage
    $fillPercentage = ($rating / 5) * 100;
@endphp

<span class="single-star-wrapper">
    <span class="star star-empty">
        <i class="bi bi-star"></i>
    </span>

    <span class="star star-filled" style="width: {{ $fillPercentage }}%">
        <i class="bi bi-star-fill"></i>
    </span>
</span>
<style>
.single-star-wrapper {
    position: relative;
    display: inline-block;
    font-size: 22px;
    line-height: 1;
}

.star {
    /* position: absolute; */
    top: 0;
    left: 0;
    white-space: nowrap;
    overflow: hidden;
}

.star-empty {
    color: #ccc; /* grey outline */
    position: relative;
}

.star-filled {
    color: #f5c518; /* yellow */
}
</style>