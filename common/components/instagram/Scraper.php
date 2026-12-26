<?php

namespace common\components\instagram;

use InstagramScraper\Exception\InstagramException;
use InstagramScraper\Exception\InstagramNotFoundException;
use InstagramScraper\Instagram;
use \GuzzleHttp\Client;
use InstagramScraper\Model\Media;
use Phpfastcache\Helper\Psr16Adapter;


/**
 * Class Scraper
 *
 * Never use the code twice
 * @package common\components\instagram
 */
class Scraper
{
    protected static $_RUN = 1;

    /**
     * @var \InstagramScraper\Instagram
     */
    protected $_instagram;

    protected $_account;

    public function __construct($account = null, $username = null, $password = null)
    {
        self::$_RUN++;

        if (self::$_RUN > 2) {
            echo "MULTI RUN SCRAPER " . __FILE__ . " LINE " . __LINE__;
            die;
        }
        $username = getenv('INSTAGRAM_USERNAME') ?: null;
        $password = getenv('INSTAGRAM_PASSWORD') ?: null;
        $this->_account = $account;

        if ($username == null) {
            $this->_instagram = new Instagram(new Client([
                'verify' => false,
                // 'version' => 3
            ]));
        } else {
            $cacheDriver = new Psr16Adapter('Files');
            $this->_instagram = Instagram::withCredentials(new Client([
                'verify' => false,
                // 'version' => 3
            ]), $username, $password, $cacheDriver);
            $this->_instagram->login();
        }

    }

    public function isExist()
    {

        $cache = \Yii::$app->cache;
        $cacheKey = 'exist_' . $this->_account;
        $existAccount = $cache->get($cacheKey);
        if (empty($existAccount)) {
            try {
                $this->_instagram->getAccount($this->_account);
                $result = true;
            } catch (InstagramNotFoundException $e) {
                $result = false;
            }
            $cache->set($cacheKey, $result);
            return $result;
        } else {
            return $existAccount;
        }

    }


    /**
     * @param $mediaId
     *
     * @return Array
     * @throws InstagramException
     * @throws InstagramNotFoundException
     */
    public function getMediaById($media_id)
    {
        $cache = \Yii::$app->cache;
        $cacheKey = "media_by_id_" . $media_id;
        $data = $cache->get($cacheKey);
        if (empty($data)) {


            try {
                $media = $this->_instagram->getMediaById($media_id);
            } catch (InstagramNotFoundException $e) {
                var_dump($e->getMessage());
                return false;
            }
            $data = [$media->getType()];
            $data['caption'] = $media->getCaption();
            switch ($media->getType()) {
                case 'image':
                    $data['images'] = [
                        [
                            'h' => $media->getImageHighResolutionUrl(),
                            'l' => $media->getImageLowResolutionUrl(),
                            's' => $media->getImageStandardResolutionUrl(),
                        ]
                    ];

                    break;
                case 'sidecar':
                    $images = [];
                    foreach ($media->getSidecarMedias() as $sidecarMedia) {
                        if ($sidecarMedia->getType() == 'image') {
                            $images[] = [
                                'h' => $sidecarMedia->getImageHighResolutionUrl(),
                                'l' => $sidecarMedia->getImageLowResolutionUrl(),
                                's' => $sidecarMedia->getImageStandardResolutionUrl(),
                            ];
                        }
                    }
                    $data['images'] = $images;
                    break;
            }
            $cache->set($cacheKey, $data, 600);
        }

        return $data;
    }

    public function getImageMedia($count = 20)
    {

        $cache = \Yii::$app->cache;
        $cacheKey = 'get_media_' . $this->_account . "_" . $count;
        $result = $cache->get($cacheKey);

        if (empty($result)) {

            $media = $this->_instagram->getMedias($this->_account, $count);
            foreach ($media as $m) {
                $images = [];
                if ($m->getType() == 'image') {
                    $images[] = [
                        'h' => $m->getImageHighResolutionUrl(),
                        'l' => $m->getImageLowResolutionUrl(),
                        's' => $m->getImageStandardResolutionUrl(),
                    ];
                } elseif ($m->getType() == 'sidecar') {
                    foreach ($m->getSidecarMedias() as $sidecarMedia) {
                        if ($sidecarMedia->getType() == 'image') {
                            $images[] = [
                                'h' => $sidecarMedia->getImageHighResolutionUrl(),
                                'l' => $sidecarMedia->getImageLowResolutionUrl(),
                                's' => $sidecarMedia->getImageStandardResolutionUrl(),
                            ];
                        }
                    }
                } else {
                    continue;
                }
                $result[] = [
                    'id' => $m->getId(),
                    'images' => $images,
                    'comment' => $m->getComments(),
                    'caption' => $m->getCaption(),
                ];

            }
            $cache->set($cacheKey, $result);
        }

        return $result;

    }

}