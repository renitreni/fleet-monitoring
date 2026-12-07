<?php

namespace App\Enums;

enum Badge: string
{
    case OnTimeServicer = 'on_time_servicer';
    case FirstTrip = 'first_trip';
    case RouteFinisher = 'route_finisher';

    public function label(): string
    {
        return match ($this) {
            self::OnTimeServicer => 'On-time servicer',
            self::FirstTrip => 'First trip',
            self::RouteFinisher => 'Route finisher',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::OnTimeServicer => 'Log an oil change before the previous one is due.',
            self::FirstTrip => 'Join your first road trip.',
            self::RouteFinisher => 'Complete a route from the route catalog.',
        };
    }
}
