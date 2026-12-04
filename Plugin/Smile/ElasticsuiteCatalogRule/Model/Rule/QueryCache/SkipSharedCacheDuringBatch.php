<?php

declare(strict_types=1);

namespace MageSuite\ElasticsuiteVirtualCategoryIndexer\Plugin\Smile\ElasticsuiteCatalogRule\Model\Rule\QueryCache;

class SkipSharedCacheDuringBatch
{
    public function __construct(
        protected \MageSuite\ElasticsuiteVirtualCategoryIndexer\Model\ElasticsuiteVirtualCategory\Model\Rule\CategorySearchQueryCache $categorySearchQueryCache
    ) {
    }

    public function beforeLoad(\Smile\ElasticsuiteCatalogRule\Model\Rule\QueryCache $subject, string $cacheKey, bool $useSharedCache = true): array
    {
        return [$cacheKey, $this->canUseSharedCache($useSharedCache)];
    }

    public function beforeSave(
        \Smile\ElasticsuiteCatalogRule\Model\Rule\QueryCache $subject,
        string $cacheKey,
        mixed $data,
        array $cacheTags,
        ?int $expiresAt,
        array $contextDependencies,
        bool $useSharedCache = true
    ): array {
        return [$cacheKey, $data, $cacheTags, $expiresAt, $contextDependencies, $this->canUseSharedCache($useSharedCache)];
    }

    protected function canUseSharedCache(bool $useSharedCache): bool
    {
        return $useSharedCache && !$this->categorySearchQueryCache->isBatchInProgress();
    }
}
