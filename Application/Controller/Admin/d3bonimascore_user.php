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

namespace D3\Bonimascore\Application\Controller\Admin;

use D3\Bonimascore\Application\Model\Constants;
use D3\Bonimascore\Application\Model\d3bonimascore;
use D3\Bonimascore\Application\Model\d3bonimascoreRequest;
use D3\Bonimascore\Application\Model\d3bonimascoreResponse;
use D3\Bonimascore\Core\d3bonimascore_conf;
use D3\ModCfg\Application\Model\Configuration\d3_cfg_mod;
use D3\ModCfg\Application\Model\Exception\d3_cfg_mod_exception;
use D3\ModCfg\Application\Model\Exception\d3ShopCompatibilityAdapterException;
use Doctrine\DBAL\DBALException;
use Doctrine\DBAL\Driver\Exception;
use Doctrine\DBAL\Query\QueryBuilder;
use OxidEsales\Eshop\Application\Controller\Admin\AdminController;
use OxidEsales\Eshop\Application\Model\User;
use OxidEsales\Eshop\Core\Exception\DatabaseConnectionException;
use OxidEsales\Eshop\Core\Exception\DatabaseErrorException;
use OxidEsales\Eshop\Core\Exception\StandardException;
use OxidEsales\Eshop\Core\Registry;
use OxidEsales\EshopCommunity\Internal\Container\ContainerFactory;
use OxidEsales\EshopCommunity\Internal\Framework\Database\QueryBuilderFactoryInterface;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class d3bonimascore_user extends AdminController
{
    /** @var d3bonimascoreResponse */
    public $bonimaresponse;
    /**
     * Current class template.
     *
     * @var string
     */
    protected $_sThisTemplate = '@'.Constants::OXID_MODULE_ID.'/admin/d3bonimascore_user';

    /**
     * @return string
     * @throws DBALException
     * @throws DatabaseConnectionException
     * @throws DatabaseErrorException
     * @throws StandardException
     * @throws Exception
     * @throws \Doctrine\DBAL\Exception
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     * @throws d3ShopCompatibilityAdapterException
     * @throws d3_cfg_mod_exception
     */
    public function render()
    {
        parent::render();

        $soxId = $this->_aViewData["oxid"] = $this->getEditObjectId();

        if ($soxId != "-1" && isset($soxId)) {
            $oUser = oxNew(User::class);
            $oUser->load($soxId);
            $this->_aViewData["edit"] = $oUser;

            $oResponse = oxNew(d3bonimascoreResponse::class);

            $oRequest = oxNew(d3bonimascoreRequest::class);
            $oRequest->buildRequestHash($oUser);

            /** @var QueryBuilder $oQB */
            $oQB = ContainerFactory::getInstance()->getContainer()->get(QueryBuilderFactoryInterface::class)->create();
            $oQB->select('response')
                ->from($oResponse->getViewName())
                ->where(
                    $oQB->expr()->and(
                        $oQB->expr()->eq('oxuserid', $oQB->createNamedParameter($soxId)),
                        $oQB->expr()->eq('d3requesthash', $oQB->createNamedParameter($oRequest->d3GetRequestHash())),
                    )
                )
                ->orderBy('date', 'DESC')
                ->setMaxResults(1);

            if ($sResponse = $oQB->execute()->fetchOne()) {
                $oResponse = oxNew(d3bonimascoreResponse::class);
                $oResponse->assign(
                    [
                        'response'  => $sResponse,
                    ]
                );
                $this->bonimaresponse =  $oResponse;
            }
        }

        return $this->_sThisTemplate;
    }

    public function save()
    {
        parent::save();

        $soxId = $this->getEditObjectId();

        $oUser = oxNew(User::class);
        $oUser->load($soxId);

        if ($this->allowAdminEdit($soxId) && $oUser->getId()) {
            $aParams = Registry::getRequest()->getRequestEscapedParameter("editval");
            $oUser->assign($aParams);
            $oUser->save();
        }
    }

    /**
     * @return false|d3bonimascore
     * @throws ContainerExceptionInterface
     * @throws DBALException
     * @throws DatabaseConnectionException
     * @throws DatabaseErrorException
     * @throws Exception
     * @throws NotFoundExceptionInterface
     * @throws StandardException
     * @throws \Doctrine\DBAL\Exception
     * @throws d3ShopCompatibilityAdapterException
     * @throws d3_cfg_mod_exception
     */
    public function getBonimaScoreConfig()
    {
        if (!$this->bonimaresponse) {
            return false;
        }

        $oBonimaScore = oxNew(d3bonimascore::class);
        $oQB = $oBonimaScore->d3BonimaScoreGetConfigSql($this->bonimaresponse);

        $ConfigId = $oQB->execute()->fetchOne();

        $oBonimaScore->load($ConfigId);

        return $oBonimaScore;
    }

    /**
     * @param false $raw
     *
     * @return false|int
     * @throws DBALException
     * @throws DatabaseConnectionException
     * @throws DatabaseErrorException
     * @throws StandardException
     * @throws d3ShopCompatibilityAdapterException
     * @throws d3_cfg_mod_exception
     */
    public function getBonimaScoreValue($raw = false)
    {
        if (!$this->bonimaresponse) {
            return false;
        }

        return $this->bonimaresponse->d3GetScoreValue($raw);
    }

    /**
     * @return false|string
     * @throws DatabaseConnectionException
     * @throws DatabaseErrorException
     */
    public function getBonimaResponseAddress()
    {
        if (!$this->bonimaresponse) {
            return false;
        }

        return $this->bonimaresponse->getResponseData()->return->auskunft->module->adresskontrollModul->adresskontrollen->adresskontrolle->adresse;
    }

    /**
     * return string|false
     *
     * @return false
     * @throws DatabaseConnectionException
     * @throws DatabaseErrorException
     */
    public function getBonimaResponsePerson()
    {
        if (!$this->bonimaresponse) {
            return false;
        }

        return $this->bonimaresponse->getResponseData()->return->auskunft->module->auftragModul->eingabedaten->person;
    }

    /**
     * @return string|false
     * @throws DatabaseConnectionException
     * @throws DatabaseErrorException
     */
    public function getBonimaResponseValidationStatus()
    {
        if (!$this->bonimaresponse) {
            return false;
        }

        return $this->bonimaresponse->getResponseData()->return->auskunft->module->adresskontrollModul->adresskontrollen->adresskontrolle->adressvalidierungsstatusGrob;
    }

    /**
     * @return string|false
     * @throws DatabaseConnectionException
     * @throws DatabaseErrorException
     */
    public function getBonimaResponsePersonIdentification()
    {
        if (!$this->bonimaresponse) {
            return false;
        }

        return $this->bonimaresponse->getResponseData()->return->auskunft->module->identModul;
    }

    /**
     * @return array|null
     * @throws DatabaseConnectionException
     * @throws DatabaseErrorException
     */
    public function getBonimaResponseTaskDetails()
    {
        if (!$this->bonimaresponse) {
            return null;
        }

        $aDetails['datum']            = $this->bonimaresponse->getResponseData()->return->auskunft->module->auftragModul->auftragErstellungsdatum;
        $aDetails['uhrzeit']          = $this->bonimaresponse->getResponseData()->return->auskunft->module->auftragModul->auftragErstellungsuhrzeit;
        $aDetails['auftragnummer']    = $this->bonimaresponse->getResponseData()->return->auskunft->module->auftragModul->auftragNummer;
        $aDetails['scores']           = $this->bonimaresponse->getResponseData()->return->auskunft->module->scoreModul->scores;

        return $aDetails;
    }

    /**
     * @return false|int
     * @throws DBALException
     * @throws DatabaseConnectionException
     * @throws DatabaseErrorException
     * @throws StandardException
     * @throws d3ShopCompatibilityAdapterException
     * @throws d3_cfg_mod_exception
     */
    public function getNextBonimaCheckDatetime()
    {
        if (!$this->bonimaresponse) {
            return false;
        }

        $iValidPeriod = $this->d3GetSettings()->getLicenseConfigData(d3bonimascore_conf::SERIAL_BIT_PREMIUMEDITION, 1) && $this->d3GetSettings()->getValue('iD3BonimaScoreValidPeriod')
            ? $this->d3GetSettings()->getValue('iD3BonimaScoreValidPeriod')
            : 1;    // response ist 1 Tag gültig
        $aDetails = $this->getBonimaResponseTaskDetails();

        $sLastCheckDatetime = strtotime($aDetails['datum'] . " " . $aDetails['uhrzeit']);

        return strtotime("+$iValidPeriod day", $sLastCheckDatetime);
    }

    /**
     * @return d3_cfg_mod|false
     * @throws DatabaseConnectionException
     * @throws DatabaseErrorException
     */
    public function d3GetSettings()
    {
        return d3_cfg_mod::get('d3bonimascore');
    }

    /**
     * @return bool
     * @throws DBALException
     * @throws DatabaseConnectionException
     * @throws DatabaseErrorException
     * @throws StandardException
     * @throws d3ShopCompatibilityAdapterException
     * @throws d3_cfg_mod_exception
     */
    public function hasPremiumOption()
    {
        return $this->d3GetSettings()->getLicenseConfigData(d3bonimascore_conf::SERIAL_BIT_PREMIUMEDITION, 1);
    }
}
