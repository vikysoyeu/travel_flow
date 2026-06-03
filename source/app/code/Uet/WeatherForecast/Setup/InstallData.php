<?php

namespace Uet\WeatherForecast\Setup;

use Magento\Framework\Setup\InstallDataInterface;
use Magento\Framework\Setup\ModuleContextInterface;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Uet\WeatherForecast\Model\ResourceModel\City;
use Uet\WeatherForecast\Model\CityFactory;
use Magento\Catalog\Model\CategoryFactory;
use Magento\Catalog\Api\CategoryRepositoryInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\UrlRewrite\Model\UrlRewriteFactory;
use Psr\Log\LoggerInterface;
use Uet\WeatherForecast\Logger\Logger as CustomLogger;

class InstallData implements InstallDataInterface
{
    protected $cityResource;
    protected $cityFactory;
    protected $categoryFactory;
    protected $categoryRepository;
    protected $storeManager;
    protected $urlRewriteFactory;
    protected $logger;


    public function __construct(
        City $cityResource,
        CityFactory $cityFactory,
        CategoryFactory $categoryFactory,
        CategoryRepositoryInterface $categoryRepository,
        StoreManagerInterface $storeManager,
        UrlRewriteFactory $urlRewriteFactory,
        CustomLogger $logger
    ) {
        $this->cityResource = $cityResource;
        $this->cityFactory = $cityFactory;
        $this->categoryFactory = $categoryFactory;
        $this->categoryRepository = $categoryRepository;
        $this->storeManager = $storeManager;
        $this->urlRewriteFactory = $urlRewriteFactory;
        $this->logger = $logger;
    }

    public function install(ModuleDataSetupInterface $setup, ModuleContextInterface $context)
    {
        $setup->startSetup();

        try {
            $this->createCategory();
        } catch (\Exception $e) {
            $this->logger->logException($e);
        }

        if (!$this->isDataPresent()) {
            $this->importDataFromCsv(__DIR__ . '/cities.csv');
        }

        $setup->endSetup();
    }

    protected function isDataPresent()
    {
        $connection = $this->cityResource->getConnection();
        $select = $connection->select()
            ->from($this->cityResource->getMainTable())
            ->limit(1);
        return (bool)$connection->fetchRow($select);
    }

    protected function importDataFromCsv($csvFile)
    {
        if (($handle = fopen($csvFile, 'r')) !== FALSE) {
            fgetcsv($handle);
            while (($data = fgetcsv($handle)) !== FALSE) {
                $item = $this->cityFactory->create();
                $item->setData([
                    'id' => $data[0],
                    'name' => $data[1],
                    'state_name' => $data[4],
                    'country_code' => $data[6],
                    'country_name' => $data[7],
                    'latitude' => $data[8],
                    'longitude' => $data[9]
                ]);

                try {
                    $this->cityResource->save($item);
                } catch (\Exception $e) {
                    $this->logger->logException($e);
                }
            }
            fclose($handle);
        }
    }

    protected function createCategory()
    {
        $this->logger->info('Attempting to create new category');
        $urlKey = 'weather-forecast';
        $urlPage = 'weatherforecast/index/index';
        $categoryCollection = $this->categoryFactory->create()->getCollection();
        $categoryCollection->addFieldToFilter('url_key', $urlKey)
                            ->setPageSize(1);
        $existingCategory = $categoryCollection->getFirstItem();

        if (!$existingCategory->isEmpty()) {
            $categoryId = $existingCategory->getId();
            $this->logger->info('Existing Category Object: ' . print_r($existingCategory->debug(), true));
        } else {
            $parentId = 2;
            $parentCategory = $this->categoryRepository->get($parentId);
            
            $weatherForecastCategory = $this->categoryFactory->create();
            try {
                $weatherForecastCategory->setName('Weather Forecast')
                    ->setIsActive(true)
                    ->setUrlKey($urlKey)
                    ->setIncludeInMenu(true)
                    ->setIsAnchor(true)
                    ->setLevel($parentCategory->getLevel() + 1)
                    ->setParentId($parentId)
                    ->setPath($parentCategory->getPath())
                    ->setStoreId($this->storeManager->getStore()->getId())
                    ->save();
                $categoryId = $weatherForecastCategory->getId();
                $this->logger->info('Category "Weather Forecast" created successfully with ID: ' . $categoryId);
            } catch (\Exception $e) {
                $this->logger->logException($e);
                return;
            }
        }

        $urlRewriteCollection = $this->urlRewriteFactory->create()->getCollection();
        $urlRewriteCollection->addFieldToFilter('request_path', $urlKey . '.html')
                            ->addFieldToFilter('entity_id', $categoryId)
                            ->addFieldToFilter('entity_type', 'category')
                            ->setPageSize(1);

        $existingRewrite = $urlRewriteCollection->getFirstItem();

        if ($existingRewrite->getId()) {
            $existingRewrite->setTargetPath($urlPage);
            $existingRewrite->save();
        } else {
            $urlRewrite = $this->urlRewriteFactory->create();
            $urlRewrite->setEntityType('category')
                    ->setEntityId($categoryId)
                    ->setRequestPath($urlKey . '.html')
                    ->setTargetPath($urlPage)
                    ->setIsAutogenerated(0)
                    ->setStoreId($this->storeManager->getStore()->getId());

            try {
                $urlRewrite->save();
            } catch (\Exception $e) {
                $this->logger->logException($e);
            }
        }
    }
}

