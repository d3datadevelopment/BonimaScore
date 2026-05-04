<?php

/**
 * This Software is the property of Data Development and is protected
 * by copyright law - it is NOT Freeware.
 *
 * Any unauthorized use of this software without a valid license
 * is a violation of the license agreement and will be prosecuted by
 * civil and criminal law.
 *
 * http://www.shopmodule.com
 *
 * @copyright (C) D3 Data Development (Inh. Thomas Dartsch)
 * @author    D3 Data Development - Daniel Seifert <support@shopmodule.com>
 * @link      http://www.oxidmodule.com
 */

use D3\Bonimascore\Application\Model\Constants;
use D3\Bonimascore\Modules\Application\Controller\d3_payment_bonimascore;
use D3\Bonimascore\Modules\Application\Controller\d3_user_bonimascore;
use D3\Bonimascore\Modules\Application\Model\d3_oxorder_bonimascore;
use D3\Bonimascore\Modules\Application\Model\d3_oxuser_bonimascore;
use OxidEsales\Eshop\Application\Controller as OxidController;
use OxidEsales\Eshop\Application\Model as OxidModel;
use D3\Bonimascore\Application\Controller\Admin as ModuleControllerAdmin;

$sMetadataVersion = '2.1';

$aModule = [
    'id'           => Constants::OXID_MODULE_ID,
    'title'        => '(D3) BonimaScore',
    'description'  => [
        'de' => 'Dieses Modul bindet BonimaScoreIdent im Checkout ein.',
        'en' => '',
    ],
    'version'      => '5.1.0.0',
    'thumbnail'    => 'picture.svg',
    'author'       => 'D&sup3; Data Development (Inh.: Thomas Dartsch)',
    'email'        => 'support@shopmodule.com',
    'url'          => 'https://www.oxidmodule.com/',
    'events'       => [
        'onActivate'    => '\D3\Bonimascore\setup\Events::onActivate',
        'onDeactivate'  => '\D3\Bonimascore\setup\Events::onDeactivate',
    ],
    'extend'       => [
        OxidModel\User::class => d3_oxuser_bonimascore::class,
        OxidModel\Order::class => d3_oxorder_bonimascore::class,
        OxidController\PaymentController::class => d3_payment_bonimascore::class,
        OxidController\UserController::class => d3_user_bonimascore::class,
    ],
    'controllers'        => [
        'd3bonimascore_matrix_frame'        => ModuleControllerAdmin\d3bonimascore_matrix_frame::class,
        'd3bonimascore_matrix_list'         => ModuleControllerAdmin\d3bonimascore_matrix_list::class,
        'd3bonimascore_matrix_main'         => ModuleControllerAdmin\d3bonimascore_matrix_main::class,
        'd3bonimascore_config_frame'        => ModuleControllerAdmin\d3bonimascore_config_frame::class,
        'd3bonimascore_config_list'         => ModuleControllerAdmin\d3bonimascore_config_list::class,
        'd3bonimascore_config_main'         => ModuleControllerAdmin\d3bonimascore_config_main::class,
        'd3bonimascore_payment_frame'       => ModuleControllerAdmin\d3bonimascore_payment_frame::class,
        'd3bonimascore_payment_list'        => ModuleControllerAdmin\d3bonimascore_payment_list::class,
        'd3bonimascore_payment_main'        => ModuleControllerAdmin\d3bonimascore_payment_main::class,
        'd3bonimascore_user'                => ModuleControllerAdmin\d3bonimascore_user::class,
        'd3bonimascore_usergroup'           => ModuleControllerAdmin\d3bonimascore_usergroup::class,
        'd3bonimascorelog_list'             => ModuleControllerAdmin\d3bonimascorelog_list::class,
        'd3bonimascorelog'                  => ModuleControllerAdmin\d3bonimascorelog::class,
        'd3bonimascore_support'             => ModuleControllerAdmin\support::class,
    ],
    'settings'     => [],
    'blocks'      => [
        [
            'template'  => 'payment_main.tpl',
            'block'     => 'admin_payment_main_form',
            'file'      => 'Application/views/blocks/admin/admin_payment_main_form.tpl',
        ],
        [
            'template'  => 'page/checkout/inc/payment_other.tpl',
            'block'     => 'checkout_payment_longdesc',
            'file'      => 'Application/views/blocks/page/checkout/inc/checkout_payment_longdesc.tpl',
        ],
        [
            'template'  => 'page/checkout/inc/payment_oxidcashondel.tpl',
            'block'     => 'checkout_payment_longdesc',
            'file'      => 'Application/views/blocks/page/checkout/inc/checkout_payment_longdesc.tpl',
        ],
        [
            'template'  => 'page/checkout/inc/payment_oxidcreditcard.tpl',
            'block'     => 'checkout_payment_longdesc',
            'file'      => 'Application/views/blocks/page/checkout/inc/checkout_payment_longdesc.tpl',
        ],
        [
            'template'  => 'page/checkout/inc/payment_oxiddebitnote.tpl',
            'block'     => 'checkout_payment_longdesc',
            'file'      => 'Application/views/blocks/page/checkout/inc/checkout_payment_longdesc.tpl',
        ],
    ],
    'templates'    => [
        '@'.Constants::OXID_MODULE_ID.'/admin/frame.tpl'                      => 'views/smarty/admin/frame.tpl',
        '@'.Constants::OXID_MODULE_ID.'/admin/list.tpl'                       => 'views/smarty/admin/list.tpl',
        '@'.Constants::OXID_MODULE_ID.'/admin/config_main.tpl'                => 'views/smarty/admin/config_main.tpl',
        '@'.Constants::OXID_MODULE_ID.'/admin/matrix_main.tpl'                => 'views/smarty/admin/matrix_main.tpl',
        '@'.Constants::OXID_MODULE_ID.'/admin/payment_main.tpl'               => 'views/smarty/admin/payment_main.tpl',
        '@'.Constants::OXID_MODULE_ID.'/admin/main.payment_box.inc.tpl'       => 'views/smarty/admin/main.payment_box.inc.tpl',
        '@'.Constants::OXID_MODULE_ID.'/admin/d3bonimascore_user.tpl'         => 'views/smarty/admin/d3bonimascore_user.tpl',
        '@'.Constants::OXID_MODULE_ID.'/admin/d3bonimascore_usergroup.tpl'    => 'views/smarty/admin/d3bonimascore_usergroup.tpl',

        '@'.Constants::OXID_MODULE_ID.'/mandatoryfields/oxuser__oxsal.tpl'    => 'views/smarty/mandatoryfields/oxuser__oxsal.tpl',
        '@'.Constants::OXID_MODULE_ID.'/mandatoryfields/oxuser__oxlname.tpl'  => 'views/smarty/mandatoryfields/oxuser__oxlname.tpl',
        '@'.Constants::OXID_MODULE_ID.'/mandatoryfields/oxuser__oxfname.tpl'  => 'views/smarty/mandatoryfields/oxuser__oxfname.tpl',
        '@'.Constants::OXID_MODULE_ID.'/mandatoryfields/oxuser__oxstreet.tpl' => 'views/smarty/mandatoryfields/oxuser__oxstreet.tpl',
        '@'.Constants::OXID_MODULE_ID.'/mandatoryfields/oxuser__oxzip.tpl'    => 'views/smarty/mandatoryfields/oxuser__oxzip.tpl',
        '@'.Constants::OXID_MODULE_ID.'/mandatoryfields/oxuser__oxbirthdate.tpl' => 'views/smarty/mandatoryfields/oxuser__oxbirthdate.tpl',
    ],
];
