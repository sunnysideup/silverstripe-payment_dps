<?php

namespace Sunnysideup\PaymentDps\Thirdparty;

use RuntimeException;

//******************************************************************************
//* Name          : PxPayCurl.inc.php
//* Description   : Classes used interact with the PxPay interface using PHP with the cURL extension installed
//* Copyright     : Payment Express 2017(c)
//* Date          : 2017-04-10
//*@version          : 2.0
//* Author          : Payment Express DevSupport
//******************************************************************************
// Use this class to parse an XML document
//******************************************************************************
// Class for PxPay request messages.
//******************************************************************************
class PxPayRequest extends PxPayMessage
{
    public $UrlFail;

    public $UrlSuccess;

    public $AmountInput;

    public $EnableAddBillCard;

    public $PxPayUserId;

    public $PxPayKey;

    public $Opt;

    public function setEnableAddBillCard($EnableBillAddCard)
    {
        $this->EnableAddBillCard = $EnableBillAddCard;
    }

    public function setUrlFail($UrlFail)
    {
        $this->UrlFail = $UrlFail;
    }

    public function setUrlSuccess($UrlSuccess)
    {
        $this->UrlSuccess = $UrlSuccess;
    }

    public function setAmountInput($AmountInput)
    {
        $this->AmountInput = sprintf('%9.2f', $AmountInput);
    }

    public function setUserId($UserId)
    {
        $this->PxPayUserId = $UserId;
    }

    public function setKey($Key)
    {
        $this->PxPayKey = $Key;
    }

    public function setOpt($Opt)
    {
        $this->Opt = $Opt;
    }

    //******************************************************************
    //Data validation
    //******************************************************************
    public function validData()
    {
        $msg = '';
        if ('Purchase' !== $this->TxnType && 'Auth' !== $this->TxnType) {
            $msg = sprintf('Invalid TxnType[%s]<br>', $this->TxnType);
        }

        if (strlen((string) $this->MerchantReference) > 64) {
            $msg = sprintf('Invalid MerchantReference [%s]<br>', $this->MerchantReference);
        }

        if (strlen((string) $this->TxnId) > 16) {
            $msg = sprintf('Invalid TxnId [%s]<br>', $this->TxnId);
        }

        if (strlen((string) $this->TxnData1) > 255) {
            $msg = sprintf('Invalid TxnData1 [%s]<br>', $this->TxnData1);
        }

        if (strlen((string) $this->TxnData2) > 255) {
            $msg = sprintf('Invalid TxnData2 [%s]<br>', $this->TxnData2);
        }

        if (strlen((string) $this->TxnData3) > 255) {
            $msg = sprintf('Invalid TxnData3 [%s]<br>', $this->TxnData3);
        }

        if (strlen((string) $this->EmailAddress) > 255) {
            $msg = sprintf('Invalid EmailAddress [%s]<br>', $this->EmailAddress);
        }

        if (strlen((string) $this->UrlFail) > 255) {
            $msg = sprintf('Invalid UrlFail [%s]<br>', $this->UrlFail);
        }

        if (strlen((string) $this->UrlSuccess) > 255) {
            $msg = sprintf('Invalid UrlSuccess [%s]<br>', $this->UrlSuccess);
        }

        if (strlen((string) $this->BillingId) > 32) {
            $msg = sprintf('Invalid BillingId [%s]<br>', $this->BillingId);
        }

        if ('' !== $msg) {
            throw new RuntimeException($msg);

            return false;
        }

        return true;
    }
}
