<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Glue\ProductsRestApiExtension\Dependency\Plugin;

use Generated\Shared\Transfer\CustomerTransfer;

/**
 * Use this plugin interface when an expansion of the `concrete-products` resource loads data from a service, a storage or a search,
 * so the data of all concrete products of one response is loaded in one request and not once per product.
 */
interface ConcreteProductsResourceBulkExpanderPluginInterface
{
    /**
     * Specification:
     * - Expands the `concrete-products` resource attributes of all concrete products of one response at once.
     * - Is called once for a collection, an included set of concrete products and a single concrete product.
     * - Returns the given concrete products, each with its expanded attributes.
     * - Keeps the keys and the entries of the given array: does not add, remove or reorder concrete products.
     * - Gets the customer of the access token, with its company user when the token has one. A guest request has none.
     *
     * @api
     *
     * @param array<int, \Generated\Shared\Transfer\ConcreteProductsRestAttributesTransfer> $concreteProductsRestAttributesTransfers Indexed by the ID of the concrete product.
     *
     * @return array<int, \Generated\Shared\Transfer\ConcreteProductsRestAttributesTransfer>
     */
    public function expand(array $concreteProductsRestAttributesTransfers, ?CustomerTransfer $customerTransfer): array;
}
