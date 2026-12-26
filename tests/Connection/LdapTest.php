<?php
/*
 * Fusio
 * A web-application to create dynamically RESTful APIs
 *
 * Copyright (C) 2015-2022 Christoph Kappestein <christoph.kappestein@gmail.com>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

namespace Fusio\Adapter\Ldap\Tests\Connection;

use Fusio\Adapter\Ldap\Connection\Ldap;
use Fusio\Adapter\Ldap\Tests\LdapTestCase;
use Fusio\Engine\Parameters;
use Symfony\Component\Ldap\LdapInterface;

/**
 * LdapTest
 *
 * @author  Christoph Kappestein <christoph.kappestein@gmail.com>
 * @license http://www.apache.org/licenses/LICENSE-2.0
 * @link    https://www.fusio-project.org/
 */
class LdapTest extends LdapTestCase
{
    public function testGetConnection(): void
    {
        /** @var Ldap $connectionFactory */
        $connectionFactory = $this->getConnectionFactory()->factory(Ldap::class);

        $config = new Parameters([
            'host' => '127.0.0.1',
            'port' => '',
            'encryption' => '',
        ]);

        $connection = $connectionFactory->getConnection($config);

        $this->assertInstanceOf(LdapInterface::class, $connection);
    }
}
