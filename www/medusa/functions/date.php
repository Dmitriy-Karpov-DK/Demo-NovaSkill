<?php

function convert_datetime_to_local(string $date): string
{
    return new \DateTime($date)->format('Y-m-d\TH:i:s.u\Z');
}
