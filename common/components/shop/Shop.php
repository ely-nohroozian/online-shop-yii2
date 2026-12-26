<?php

namespace common\components\shop;

use common\models\shop\ShopCategory;
use common\models\template\Template;
use phpDocumentor\Reflection\DocBlock\Tags\Throws;
use yii\base\Component;
use Yii;
use \common\models\Category;

class Shop extends Component
{

    protected $_shop = null;

    public function __construct()
    {
//        $this->_getShop();

    }

    protected function _getShop(){
        return \common\models\shop\Shop::find()->one();
        if($this->_shop == null){
            if(basename(Yii::getAlias('@app')) == 'frontend'){
                $url =  preg_replace("/[^a-z0-9,.,-]/", "", preg_replace("/[^a-z0-9,.,-]/", "", strtolower($_SERVER['SERVER_NAME'])));
                $this->_shop = \common\models\shop\Shop::findOne(['url' => $url]);
            }else{
                $shopId = !empty(Yii::$app->session->get('shopDetail')) ? Yii::$app->session->get('shopDetail')->id : 1;
                $this->_shop = \common\models\shop\Shop::findOne(['id' => $shopId]);
            }
        }
        if(empty($this->_shop)){
            throw new \Exception('درخواست شما یافت نشد');
        }
        return $this->_shop;
    }

    public function getShop(){
        return $this->_getShop();
    }

    public function getId(){
        return $this->_getShop()->id;
    }

    public function getName(){
        return $this->_getShop()->name;
    }

    public function getTemplateId($module = 'frontend'){
        $template = $this->_getShop()->template;
        if($template){
            return $template->id;
        }else{
            /**
             * @todo set default
             */
            return 0;
        }
    }

    public function getCategory(){
        $shopCats = ShopCategory::find()
            ->select('category_id')
            ->indexBy('category_id')
            ->where(['shop_id' => $this->getId()])->all();

        return Category::getChildsCategory(array_keys($shopCats));

    }


    private function buildTree(array &$elements, $parentId = 0) {
        $branch = array();

        foreach ($elements as $element) {
            if ($element['parent_id'] == $parentId) {
                $children = $this->buildTree($elements, $element['id']);
                if ($children) {
                    $element['children'] = $children;
                }
                $branch[$element['id']] = $element;
                unset($elements[$element['id']]);
            }
        }
        return $branch;
    }

    public function getTreeCategory(){
        $cat = $this->getShopCategory();
        return $this->buildTree($cat);
    }

    public function getShopCategory(){
        return Category::find()
            ->innerJoin(ShopCategory::tableName(), ShopCategory::tableName().".category_id = ".Category::tableName().".id")
            ->select([Category::tableName().".id", 'name', 'parent_id'])
            ->indexBy("id")
            ->where(['shop_id' => $this->getId()])
            ->all();

    }

    static public function isExistByDomain(){
        $url =  preg_replace("/[^a-z0-9,.,-]/", "", preg_replace("/[^a-z0-9,.,-]/", "", strtolower($_SERVER['SERVER_NAME'])));

        $shop  = \common\models\shop\Shop::findOne(['url' => $url]);
        if(empty($shop)){
            return false;
        }
        return true;
    }

}