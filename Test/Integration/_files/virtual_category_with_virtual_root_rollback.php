<?php

declare(strict_types=1);

$objectManager = \Magento\TestFramework\Helper\Bootstrap::getObjectManager();
$registry = $objectManager->get(\Magento\Framework\Registry::class);
$registry->unregister('isSecureArea');
$registry->register('isSecureArea', true);

$productCollection = $objectManager->create(\Magento\Catalog\Model\ResourceModel\Product\Collection::class);
$productCollection->addAttributeToFilter('sku', 'virtual_root_source_product');
$productCollection->delete();
$objectManager->get(\Magento\Catalog\Model\ProductRepository::class)->cleanCache();

$categoryIds = [4443, 4442, 4441];
$categoryCollection = $objectManager->create(\Magento\Catalog\Model\ResourceModel\Category\Collection::class);
$categoryCollection->addAttributeToFilter('entity_id', ['in' => $categoryIds]);
$categoryCollection->delete();

// The elasticsuite cache type is disabled again when rollbacks run, so the clean done by Elasticsuite on delete is a no-op.
$cacheTags = $objectManager->get(\Smile\ElasticsuiteVirtualCategory\Model\Rule\DependencyCollector::class)->getCacheTags($categoryIds);
$objectManager->get(\Magento\Framework\App\CacheInterface::class)->clean($cacheTags);

$registry->unregister('isSecureArea');
$registry->register('isSecureArea', false);
