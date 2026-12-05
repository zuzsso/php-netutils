<?php

declare(strict_types=1);

namespace NetUtils\UseCase;


use NetUtils\Type\IpV4;

interface GetLocalHostIpV4
{
    /**
     *  Gets this host public IP address in V4 format
     */
    public static function getPublicAddress(): IpV4;

    /**
     * Gets this host local IP address in V4 format
     */
    public static function getLocalAddress(): IpV4;
}
