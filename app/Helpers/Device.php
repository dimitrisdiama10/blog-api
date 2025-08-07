<?php

namespace App\Helpers;

use DeviceDetector\ClientHints;
use DeviceDetector\DeviceDetector;
use DeviceDetector\Parser\Device\AbstractDeviceParser;
use DeviceDetector\Cache\LaravelCache;
use Illuminate\Support\Facades\Http;

class Device
{
    public static function name()
    {
        AbstractDeviceParser::setVersionTruncation(AbstractDeviceParser::VERSION_TRUNCATION_NONE);
        $userAgent = request()->userAgent();
        $clientHints = ClientHints::factory($_SERVER);

        $dd = new DeviceDetector($userAgent, $clientHints);
        $dd->setCache(new LaravelCache());
        $dd->skipBotDetection();
        $dd->parse();

        $parts = [
            $dd->getBrandName(),
            $dd->getModel(),
            $dd->getOs()["name"] ?? "",
            $dd->getClient()["name"] ?? "",
            $dd->getDeviceName()
        ];

        return implode(" ", array_filter($parts));
    }

    public static function tokenName(){
        return self::name() ?: 'Unknown device';
    }
    
}