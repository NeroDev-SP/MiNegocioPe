<?php

namespace App\Services\Sunat;

use App\Models\OrderReceipt;
use Carbon\Carbon;
use DOMDocument;

class GenerateSunatXmlService
{
    /**
     * Genera el XML UBL 2.1 para una boleta electrónica.
     * 
     * Usa snapshots del receipt, no toca la base de datos.
     */
    public static function generate(OrderReceipt $receipt): string
    {
        $store = $receipt->store;
        $order = $receipt->order;
        $items = $receipt->items_snapshot;
        $customer = $receipt->customer_snapshot;

        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->formatOutput = true;

        // Root: Invoice (Boleta)
        $invoice = $doc->createElementNS('urn:oasis:names:specification:ubl:schema:xsd:Invoice-2', 'Invoice');
        $invoice->setAttributeNS('http://www.w3.org/2001/XMLSchema-instance', 'xsi:schemaLocation', 'urn:oasis:names:specification:ubl:schema:xsd:Invoice-2 ../xsd/maindoc/UBL-Invoice-2.1.xsd');
        $doc->appendChild($invoice);

        // UBLVersionID
        $ublVersion = $doc->createElement('cbc:UBLVersionID', '2.1');
        $invoice->appendChild($ublVersion);

        // CustomizationID (versión del formato)
        $customization = $doc->createElement('cbc:CustomizationID', '2.0');
        $invoice->appendChild($customization);

        // ID (Número de boleta: Serie-Correlativo)
        $series = $store->sunat_series ?? config('sunat.default_series', 'B001');
        $numberFormatted = str_pad($receipt->number, 6, '0', STR_PAD_LEFT);
        $id = $doc->createElement('cbc:ID', "{$series}-{$numberFormatted}");
        $invoice->appendChild($id);

        // IssueDate (Fecha de emisión)
        $issueDate = $doc->createElement('cbc:IssueDate', $receipt->issued_at->format('Y-m-d'));
        $invoice->appendChild($issueDate);

        // IssueTime (Hora de emisión)
        $issueTime = $doc->createElement('cbc:IssueTime', $receipt->issued_at->format('H:i:s'));
        $invoice->appendChild($issueTime);

        // InvoiceTypeCode (Tipo de comprobante: Boleta = 03)
        $invoiceTypeCode = $doc->createElement('cbc:InvoiceTypeCode');
        $invoiceTypeCode->setAttribute('listID', '0101');
        $invoiceTypeCode->setAttribute('listAgencyName', 'PE:SUNAT');
        $invoiceTypeCode->setAttribute('listName', 'Tipo de Documento');
        $invoiceTypeCode->setAttribute('listURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo01');
        $invoiceTypeCode->textContent = '03'; // Boleta
        $invoice->appendChild($invoiceTypeCode);

        // Note (Leyenda: Detracciones, etc.)
        $note = $doc->createElement('cbc:Note');
        $note->setAttribute('languageLocaleID', '1000');
        $note->textContent = 'TRANSFERENCIA GRATUITA DE UN BIEN Y/O SERVICIO PRESTADO GRATUITAMENTE';
        $invoice->appendChild($note);

        // DocumentCurrencyCode (Moneda: PEN)
        $currency = $doc->createElement('cbc:DocumentCurrencyCode', $receipt->currency);
        $currency->setAttribute('listID', 'ISO 4217 Alpha');
        $currency->setAttribute('listName', 'Currency');
        $currency->setAttribute('listAgencyName', 'United Nations Economic Commission for Europe');
        $currency->setAttribute('listURI', 'urn:un:unece:uncefact:codelist:specification:5639:1988');
        $invoice->appendChild($currency);

        // AccountingSupplierParty (Emisor: Store)
        $supplier = $doc->createElement('cac:AccountingSupplierParty');
        $supplierParty = $doc->createElement('cac:Party');
        
        // PartyIdentification (RUC)
        $supplierId = $doc->createElement('cac:PartyIdentification');
        $supplierIdId = $doc->createElement('cbc:ID', $store->ruc ?? '00000000000');
        $supplierIdId->setAttribute('schemeID', '6'); // RUC
        $supplierIdId->setAttribute('schemeName', 'Documento de Identidad');
        $supplierIdId->setAttribute('schemeAgencyName', 'PE:SUNAT');
        $supplierIdId->setAttribute('schemeURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo06');
        $supplierId->appendChild($supplierIdId);
        $supplierParty->appendChild($supplierId);

        // PartyLegalEntity (Razón social)
        $legalEntity = $doc->createElement('cac:PartyLegalEntity');
        $registrationName = $doc->createElement('cbc:RegistrationName', $store->business_name ?? $store->name);
        $legalEntity->appendChild($registrationName);
        
        if ($store->address) {
            $registrationAddress = $doc->createElement('cac:RegistrationAddress');
            $addressLine = $doc->createElement('cac:AddressLine');
            $line = $doc->createElement('cbc:Line', $store->address);
            $addressLine->appendChild($line);
            $registrationAddress->appendChild($addressLine);
            $legalEntity->appendChild($registrationAddress);
        }
        
        $supplierParty->appendChild($legalEntity);
        $supplier->appendChild($supplierParty);
        $invoice->appendChild($supplier);

        // AccountingCustomerParty (Cliente)
        $customerParty = $doc->createElement('cac:AccountingCustomerParty');
        $customerPartyParty = $doc->createElement('cac:Party');
        
        $customerId = $doc->createElement('cac:PartyIdentification');
        // Si no hay documento, usar "Consumidor final" (00000000)
        $customerDoc = $customer['document'] ?? '00000000';
        $customerIdId = $doc->createElement('cbc:ID', $customerDoc);
        $customerIdId->setAttribute('schemeID', $customerDoc === '00000000' ? '0' : '1'); // 0=Sin doc, 1=DNI
        $customerId->appendChild($customerIdId);
        $customerPartyParty->appendChild($customerId);

        // PartyLegalEntity (Nombre del cliente o "Consumidor final")
        $customerLegalEntity = $doc->createElement('cac:PartyLegalEntity');
        $customerName = $doc->createElement('cbc:RegistrationName', $customer['name'] ?? 'Consumidor final');
        $customerLegalEntity->appendChild($customerName);
        $customerPartyParty->appendChild($customerLegalEntity);
        $customerParty->appendChild($customerPartyParty);
        $invoice->appendChild($customerParty);

        // TaxTotal (Totales de impuestos)
        $taxTotal = $doc->createElement('cac:TaxTotal');
        $taxAmount = $doc->createElement('cbc:TaxAmount', number_format($receipt->tax, 2, '.', ''));
        $taxAmount->setAttribute('currencyID', $receipt->currency);
        $taxTotal->appendChild($taxAmount);

        // TaxSubtotal (IGV 18%)
        if ($receipt->tax > 0) {
            $taxSubtotal = $doc->createElement('cac:TaxSubtotal');
            $taxableAmount = $doc->createElement('cbc:TaxableAmount', number_format($receipt->subtotal, 2, '.', ''));
            $taxableAmount->setAttribute('currencyID', $receipt->currency);
            $taxSubtotal->appendChild($taxableAmount);

            $taxAmountItem = $doc->createElement('cbc:TaxAmount', number_format($receipt->tax, 2, '.', ''));
            $taxAmountItem->setAttribute('currencyID', $receipt->currency);
            $taxSubtotal->appendChild($taxAmountItem);

            $taxCategory = $doc->createElement('cac:TaxCategory');
            $taxScheme = $doc->createElement('cac:TaxScheme');
            $taxSchemeId = $doc->createElement('cbc:ID', '1000'); // IGV
            $taxSchemeId->setAttribute('schemeID', 'UN/ECE 5153');
            $taxSchemeId->setAttribute('schemeName', 'Codigo de tributos');
            $taxScheme->appendChild($taxSchemeId);
            $taxCategory->appendChild($taxScheme);
            $taxSubtotal->appendChild($taxCategory);
            $taxTotal->appendChild($taxSubtotal);
        }
        $invoice->appendChild($taxTotal);

        // LegalMonetaryTotal (Totales)
        $monetaryTotal = $doc->createElement('cac:LegalMonetaryTotal');
        
        $lineExtensionAmount = $doc->createElement('cbc:LineExtensionAmount', number_format($receipt->subtotal, 2, '.', ''));
        $lineExtensionAmount->setAttribute('currencyID', $receipt->currency);
        $monetaryTotal->appendChild($lineExtensionAmount);

        $taxInclusiveAmount = $doc->createElement('cbc:TaxInclusiveAmount', number_format($receipt->total, 2, '.', ''));
        $taxInclusiveAmount->setAttribute('currencyID', $receipt->currency);
        $monetaryTotal->appendChild($taxInclusiveAmount);

        $payableAmount = $doc->createElement('cbc:PayableAmount', number_format($receipt->total, 2, '.', ''));
        $payableAmount->setAttribute('currencyID', $receipt->currency);
        $monetaryTotal->appendChild($payableAmount);

        $invoice->appendChild($monetaryTotal);

        // InvoiceLines (Items)
        foreach ($items as $index => $item) {
            $line = $doc->createElement('cac:InvoiceLine');
            
            $lineId = $doc->createElement('cbc:ID', $index + 1);
            $line->appendChild($lineId);

            $invoicedQuantity = $doc->createElement('cbc:InvoicedQuantity', $item['quantity'] ?? 1);
            $invoicedQuantity->setAttribute('unitCode', 'NIU'); // Unidad
            $invoicedQuantity->setAttribute('unitCodeListID', 'UN/ECE rec 20');
            $invoicedQuantity->setAttribute('unitCodeListAgencyName', 'United Nations Economic Commission for Europe');
            $invoicedQuantity->setAttribute('unitCodeListName', 'Unit Code');
            $line->appendChild($invoicedQuantity);

            $lineExtensionAmount = $doc->createElement('cbc:LineExtensionAmount', number_format($item['subtotal'] ?? 0, 2, '.', ''));
            $lineExtensionAmount->setAttribute('currencyID', $receipt->currency);
            $line->appendChild($lineExtensionAmount);

            // PricingReference (Precio de venta)
            $pricingReference = $doc->createElement('cac:PricingReference');
            $alternativeConditionPrice = $doc->createElement('cac:AlternativeConditionPrice');
            $priceAmount = $doc->createElement('cbc:PriceAmount', number_format($item['price'] ?? 0, 2, '.', ''));
            $priceAmount->setAttribute('currencyID', $receipt->currency);
            $alternativeConditionPrice->appendChild($priceAmount);
            $priceTypeCode = $doc->createElement('cbc:PriceTypeCode', '01'); // Precio unitario
            $priceTypeCode->setAttribute('listName', 'Tipo de Precio');
            $priceTypeCode->setAttribute('listAgencyName', 'PE:SUNAT');
            $priceTypeCode->setAttribute('listURI', 'urn:pe:gob:sunat:cpe:see:gem:catalogos:catalogo16');
            $alternativeConditionPrice->appendChild($priceTypeCode);
            $pricingReference->appendChild($alternativeConditionPrice);
            $line->appendChild($pricingReference);

            // Item (Descripción del producto)
            $itemElement = $doc->createElement('cac:Item');
            $description = $doc->createElement('cbc:Description', $item['product_name'] ?? 'Producto');
            $itemElement->appendChild($description);
            $line->appendChild($itemElement);

            // Price (Precio unitario)
            $price = $doc->createElement('cac:Price');
            $priceAmount = $doc->createElement('cbc:PriceAmount', number_format($item['price'] ?? 0, 2, '.', ''));
            $priceAmount->setAttribute('currencyID', $receipt->currency);
            $price->appendChild($priceAmount);
            $line->appendChild($price);

            $invoice->appendChild($line);
        }

        return $doc->saveXML();
    }
}

