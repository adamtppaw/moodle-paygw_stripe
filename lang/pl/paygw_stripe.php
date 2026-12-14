<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for component 'paygw_stripe', language 'pl'
 *
 * Complete translation shipped with the plugin. The Moodle language pack (AMOS) translates only
 * a few of these strings; Moodle loads this file first and then the language pack, so strings
 * present in the language pack override the ones below, and all the others come from here.
 *
 * @package    paygw_stripe
 * @copyright  2021 Alex Morris <alex@navra.nz>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['actions'] = 'Akcje';
$string['allowpromotioncodes'] = 'Zezwalaj na kody promocyjne';
$string['alreadydeliveredcourse'] = 'Ten kurs został już Ci udostępniony. Jeśli uważasz, że to błąd, skontaktuj się z administratorem serwisu.';
$string['anchoredbilling'] = 'Rozliczaj od początku okresu subskrypcji (stały dzień rozliczenia).';
$string['anchoredbilling_help'] = 'Np. przy subskrypcji miesięcznej opłata pobierana jest 1. dnia każdego miesiąca. Jeśli użytkownik zapisze się w połowie miesiąca, zapłaci proporcjonalną kwotę za okres od dnia zapisu do końca miesiąca.';
$string['apikey'] = 'Klucz API';
$string['apikey_help'] = 'Klucz API, którym wtyczka identyfikuje się w Stripe (klucz publiczny, pk_...).';
$string['apiwebhookerror'] = 'Nie udało się utworzyć webhooka przy użyciu podanych kluczy API.';
$string['cancel'] = 'Anuluj';
$string['cancelsubscription'] = 'Anuluj subskrypcję';
$string['cancelsubscriptionconfirm'] = 'Czy masz pewność, że chcesz anulować tą subskrypcję?';
$string['cancelsubscriptionconfirmgeneric'] = 'Czy na pewno chcesz anulować tę subskrypcję?';
$string['cancelsubscriptionconfirmuntil'] = 'Czy na pewno chcesz anulować tę subskrypcję? Zakończy się {$a}. Do tego dnia masz dostęp do kursów i możesz wznowić subskrypcję na stronie subskrypcji.';
$string['cancelsubscriptions'] = 'Zmień subskrypcje';
$string['changeplan'] = 'Zmień plan';
$string['changeplannotoffered'] = 'Tej subskrypcji nie można zmienić na inny plan w trakcie opłaconego okresu. Jeśli chcesz przejść na inny plan, anuluj subskrypcję – pozostanie aktywna do {$a} – a po jej zakończeniu kup nowy plan.';
$string['changeplannotofferedgeneric'] = 'Tej subskrypcji nie można zmienić na inny plan w trakcie opłaconego okresu. Jeśli chcesz przejść na inny plan, anuluj subskrypcję, a po jej zakończeniu kup nowy plan.';
$string['changeplanunavailable'] = 'Zmiana planu jest teraz niedostępna. Spróbuj ponownie później lub skontaktuj się z nami.';
$string['collectbillingaddress'] = 'Zbieraj adres rozliczeniowy';
$string['collectbillingaddress_desc'] = 'Wymagaj adresu rozliczeniowego na stronie płatności';
$string['customerdescription'] = 'ID użytkownika Moodle:{$a}';
$string['customerdescriptionuser'] = 'ID użytkownika Moodle: {$a}';
$string['customsubscriptioninterval'] = 'Własny okres subskrypcji';
$string['customsubscriptioninterval:day'] = 'Dzień';
$string['customsubscriptioninterval:month'] = 'Miesiąc';
$string['customsubscriptioninterval:week'] = 'Tydzień';
$string['customsubscriptioninterval:year'] = 'Rok';
$string['customsubscriptionintervalcount'] = 'Liczba jednostek własnego okresu subskrypcji';
$string['customsubscriptionintervalcount_help'] = '';
$string['defaulttaxbehavior'] = 'Domyślne naliczanie podatku';
$string['defaulttaxbehavior_help'] = 'Czy podatek Stripe Tax jest domyślnie wliczony w cenę, czy doliczany do niej. Dotyczy tylko trybu automatycznego; przy ręcznych stawkach ustawia się to w samej stawce w panelu Stripe.';
$string['enableautomatictax'] = 'Włącz automatyczne podatki';
$string['enableautomatictax_desc'] = 'Automatyczny podatek musi być włączony i skonfigurowany w panelu Stripe.';
$string['failedtosetdefaultpaymentmethod'] = 'Nie udało się ustawić metody płatności dla subskrypcji. Spróbuj ponownie.';
$string['fee'] = 'Opłata';
$string['forcedlocale'] = 'Wymuś język';
$string['forcedlocale_desc'] = 'Wymuś język strony płatności, faktur i innych stron Stripe. Jeśli pole jest puste, używany jest język użytkownika z ustawień Moodle.';
$string['gatewaydescription'] = 'Stripe to autoryzowany operator płatności obsługujący transakcje kartami płatniczymi.';
$string['gatewayname'] = 'Stripe';
$string['invalidinvoicebankcountry'] = 'Wybierz obsługiwany kraj banku dla faktur w EUR: DE, FR, IE albo NL.';
$string['invalidinvoicebinding'] = 'Faktura Stripe nie pasuje do pierwotnego zakupu. Skontaktuj się z administratorem serwisu.';
$string['invalidinvoicecontinuation'] = 'Ten link do danych rozliczeniowych jest nieprawidłowy, wygasł albo został anulowany. Rozpocznij zakup od nowa.';
$string['invalidsessionbinding'] = 'Ta sesja płatności nie dotyczy wybranego zakupu.';
$string['invoicealreadyactive'] = 'Dla tego zakupu trwa już proces rozliczenia albo istnieje nieopłacona faktura. Dokończ albo anuluj bieżący proces lub skorzystaj z istniejącej faktury, zanim zaczniesz nowy.';
$string['invoicebankcountry'] = 'Kraj banku dla faktur w EUR';
$string['invoicebankcountry_help'] = 'Nowe zakupy na fakturę w EUR zachowują metody płatności wynikające z ustawień faktur Stripe i dodatkowo oferują przelew bankowy w UE. Wybierz kraj danych bankowych generowanych przez Stripe: Niemcy, Francja, Irlandia albo Holandia. Domyślnie Niemcy (DE). To nie jest kraj rozliczeniowy klienta. Wybór jest zapisywany w chwili rozpoczęcia zakupu. Pozostałe waluty korzystają z ustawień płatności faktur w Stripe.';
$string['invoicebillingcancelled'] = 'Wróciłeś z kroku danych rozliczeniowych. Ten powrót nie utworzył nowej faktury.';
$string['invoicebillingincomplete'] = 'Zapisz w Stripe nazwę, adres e-mail i adres rozliczeniowy, zanim przejdziesz dalej.';
$string['invoicebusy'] = 'Ta faktura jest właśnie przetwarzana. Spróbuj ponownie za chwilę.';
$string['invoicecreation'] = 'Automatyczne faktury';
$string['invoicecreation_desc'] = 'Twórz fakturę po zakupie przy płatnościach jednorazowych';
$string['invoicedeliveryfailed'] = 'Nie udało się dostarczyć opłaconego zamówienia. Stripe ponowi powiadomienie.';
$string['invoiceemailfailed'] = 'Faktura została wystawiona, ale nie udało się potwierdzić wysłania e-maila. Odśwież stronę, aby ponowić dla tej samej faktury. Jeśli problem się powtarza, skontaktuj się z administratorem serwisu.';
$string['invoiceemailrecoveryrequired'] = 'Stan wysyłki e-maila z fakturą wymaga sprawdzenia. Poproś administratora serwisu o sprawdzenie faktury w Stripe przed ponownym wysłaniem.';
$string['invoicepaymentmethodsfailed'] = 'Nie udało się przygotować opcji płatności faktury. Odśwież stronę, aby ponowić dla tej samej faktury. E-mail z fakturą nie został jeszcze wysłany. Jeśli problem się powtarza, skontaktuj się z administratorem serwisu.';
$string['invoicepromotionapply'] = 'Zastosuj kod';
$string['invoicepromotionchanged'] = 'Kod zmienił się w trakcie sprawdzania. Zastosuj aktualny kod ponownie.';
$string['invoicepromotionchecking'] = 'Sprawdzanie kodu…';
$string['invoicepromotioncode'] = 'Kod promocyjny';
$string['invoicepromotioncode_help'] = 'Opcjonalnie. Wpisz kod promocyjny Stripe i zastosuj go, zanim przejdziesz dalej. Rabat dotyczy tylko płatności na fakturę.';
$string['invoicepromotioncodes'] = 'Zezwalaj na kody promocyjne przy płatności na fakturę';
$string['invoicepromotioncodes_help'] = 'Pokazuj opcjonalne pole kodu w oknie wyboru bramki płatności, gdy wybrany jest Stripe. Bezpośrednie linki płatności pokazują zamiast tego stronę z polem kodu. Kody są sprawdzane w Stripe i stosowane przed wystawieniem faktury. Istniejące faktury zachowują pierwotny rabat i kwotę.';
$string['invoicepromotioncontinue'] = 'Przejdź do danych rozliczeniowych';
$string['invoicepromotioncontinueexisting'] = 'Kontynuuj z istniejącą fakturą';
$string['invoicepromotiondisabled'] = 'Kody promocyjne dla tej płatności na fakturę nie są już dostępne. Rozpocznij płatność od nowa.';
$string['invoicepromotionestimate'] = 'Szacowana kwota po rabacie: {$a}. Ostateczne podatki i zaokrąglenia zostaną naliczone na fakturze.';
$string['invoicepromotionexpired'] = 'Poprzedni wybór wygasł albo zmieniły się szczegóły zakupu. Wpisz kod ponownie albo kontynuuj z pustym polem.';
$string['invoicepromotionintro'] = 'Przed przejściem do danych rozliczeniowych możesz wpisać kod promocyjny. Zostaw pole puste, aby kontynuować bez rabatu.';
$string['invoicepromotioninvalid'] = 'Ten kod promocyjny jest nieprawidłowy, wygasł albo nie jest dostępny dla tego klienta, waluty lub kursu.';
$string['invoicepromotionlocked'] = 'Dla tego zakupu istnieje już faktura z innym wyborem kodu promocyjnego. Skorzystaj z istniejącej faktury albo poproś o jej unieważnienie przed nowym zakupem.';
$string['invoicepromotionratelimit'] = 'Zbyt wiele prób sprawdzenia kodu. Odczekaj minutę i spróbuj ponownie.';
$string['invoicepromotionresume'] = 'Tworzenie faktury dla tego zakupu już się rozpoczęło. Kontynuuj z istniejącą fakturą, aby zachować pierwotny rabat i kwotę. Nowego kodu nie można zastosować.';
$string['invoicepromotiontitle'] = 'Płatność na fakturę i kod promocyjny';
$string['invoicepromotionunavailable'] = 'Nie udało się teraz sprawdzić kodu promocyjnego. Spróbuj ponownie.';
$string['invoicepromotionwithout'] = 'Kontynuuj bez rabatu. Kwota przed ostatecznym naliczeniem podatku: {$a}.';
$string['invoicerecoveryrequired'] = 'Ta próba wystawienia faktury wymaga sprawdzenia. Poproś administratora serwisu o sprawdzenie Stripe przed ponowieniem zakupu.';
$string['invoiceunavailable'] = 'Ta faktura jest niedostępna. Skontaktuj się z administratorem serwisu albo rozpocznij zakup od nowa, jeśli faktura została unieważniona.';
$string['manualtaxrate'] = 'ID ręcznej stawki podatku';
$string['manualtaxrate_help'] = 'ID stawki podatkowej Stripe stosowanej do każdej pozycji, w formacie <code>txr_...</code>. Stawkę tworzy się w panelu Stripe w sekcji Katalog produktów &gt; Stawki podatkowe (tam ustawia się kraj, procent i to, czy podatek jest wliczony w cenę). ID zależy od trybu: stawka z trybu testowego nie działa w trybie produkcyjnym, więc użyj stawki utworzonej na tym samym koncie i w tym samym trybie co klucze tej bramki. Używane tylko w trybie „Ręczna stawka podatku”.';
$string['manualtaxrate_required'] = 'W trybie „Ręczna stawka podatku” trzeba podać ID stawki podatkowej.';
$string['messageprovider:payment_failed'] = 'Powiadomienie o nieudanej płatności odroczonej';
$string['messageprovider:payment_successful'] = 'Potwierdzenie zaksięgowania płatności odroczonej';
$string['moreactions'] = 'Więcej akcji';
$string['payment:failed:message'] = 'Nie udało się zaksięgować Twojej płatności. Sprawdź dane płatności i spróbuj ponownie.';
$string['payment:failed:subject'] = 'Płatność nieudana';
$string['payment:successful:message'] = 'Twoja płatność została zaksięgowana. Możesz teraz przejść do: {$a->url}';
$string['payment:successful:subject'] = 'Płatność zakończona powodzeniem';
$string['paymentcancelled'] = 'Płatność została anulowana';
$string['paymenterror'] = 'Wystąpił błąd podczas przetwarzania płatności. Skontaktuj się z administratorem serwisu.';
$string['paymentmethod:alipay'] = 'Alipay';
$string['paymentmethod:bancontact'] = 'Bancontact';
$string['paymentmethod:card'] = 'Karta';
$string['paymentmethod:eps'] = 'EPS';
$string['paymentmethod:giropay'] = 'giropay';
$string['paymentmethod:ideal'] = 'iDEAL';
$string['paymentmethod:klarna'] = 'Klarna';
$string['paymentmethod:netbanking'] = 'NetBanking';
$string['paymentmethod:nz_bank_account'] = 'NZ BECS Direct Debit';
$string['paymentmethod:p24'] = 'P24';
$string['paymentmethod:paypal'] = 'PayPal';
$string['paymentmethod:sepa_debit'] = 'Polecenie zapłaty SEPA';
$string['paymentmethod:sofort'] = 'Sofort';
$string['paymentmethod:twint'] = 'TWINT';
$string['paymentmethod:upi'] = 'UPI';
$string['paymentmethod:wechat_pay'] = 'WeChat Pay';
$string['paymentmethodconfiguration'] = 'Konfiguracja metod płatności';
$string['paymentmethodconfiguration_help'] = 'Wybierz konfigurację metod płatności Stripe dla tej bramki. Metody płatności zmieniasz w panelu Stripe.';
$string['paymentmethodconfigurationlink'] = 'Metodami płatności zarządzasz na <a href="https://dashboard.stripe.com/settings/payment_methods">stronie ustawień panelu Stripe</a>.';
$string['paymentmethodconfigurationsavekeysfirst'] = 'Najpierw zapisz klucze API Stripe, potem wybierz konfigurację metod płatności.';
$string['paymentmethods'] = 'Metody płatności';
$string['paymentnotcompleted'] = 'Płatność nie została zakończona, więc dostęp nie został przyznany. Możesz spróbować ponownie.';
$string['paymentpending'] = 'Płatność jest w trakcie realizacji. Zostaniesz zapisany na kurs, gdy płatność zostanie zaksięgowana.';
$string['paymentsuccessful'] = 'Płatność zakończona powodzeniem';
$string['paymenttype'] = 'Typ płatności';
$string['paymenttype:invoice'] = 'Płatność na fakturę';
$string['paymenttype:onetime'] = 'Jednorazowo';
$string['paymenttype:subscription'] = 'Subskrypcja';
$string['paymenttype_help'] = 'Płatność na fakturę najpierw zbiera dane rozliczeniowe w Stripe, potem wysyła e-mailem i otwiera osobną fakturę z terminem płatności 14 dni. Stripe wysyła e-mail na rozliczeniowy adres e-mail. Dostęp do kursu jest przyznawany dopiero, gdy Stripe zgłosi opłacenie faktury. Aby przyjmować kody przed wystawieniem faktury, włącz „Zezwalaj na kody promocyjne przy płatności na fakturę”. Ustawienia kodów i metod płatności strony płatności (Checkout) są osobne.';
$string['planchanged'] = 'Plan subskrypcji został zmieniony.';
$string['pluginname'] = 'Stripe';
$string['pluginname_desc'] = 'Wtyczka Stripe umożliwia przyjmowanie płatności przez Stripe.';
$string['privacy:metadata:stripe_checkout_sessions'] = 'Przechowuje dane sesji płatności w celu śledzenia historii płatności';
$string['privacy:metadata:stripe_checkout_sessions:userid'] = 'ID użytkownika Moodle';
$string['privacy:metadata:stripe_customers'] = 'Przechowuje powiązanie użytkowników Moodle z obiektami klientów w Stripe';
$string['privacy:metadata:stripe_customers:billingmanaged'] = 'Czy dane rozliczeniowe są prowadzone w Stripe zamiast w profilu Moodle';
$string['privacy:metadata:stripe_customers:customerid'] = 'ID klienta zwrócone przez Stripe';
$string['privacy:metadata:stripe_customers:userid'] = 'ID użytkownika Moodle';
$string['privacy:metadata:stripe_intents'] = 'Przechowuje dane intencji płatności w celu śledzenia historii płatności';
$string['privacy:metadata:stripe_intents:userid'] = 'ID użytkownika Moodle';
$string['privacy:metadata:stripe_invoices'] = 'Przechowuje trwające procesy rozliczeń oraz powiązania z fakturą, zakupem i płatnością w Stripe. Dane rozliczeniowe i podatkowe pozostają w Stripe.';
$string['privacy:metadata:stripe_invoices:amounttotal'] = 'Kwota faktury w najmniejszej jednostce waluty';
$string['privacy:metadata:stripe_invoices:banktransfercountry'] = 'Kraj banku wybrany dla zakupu na fakturę w EUR';
$string['privacy:metadata:stripe_invoices:customerid'] = 'ID klienta Stripe';
$string['privacy:metadata:stripe_invoices:delivered'] = 'Czy zakup został dostarczony';
$string['privacy:metadata:stripe_invoices:emailstatus'] = 'Stan wysyłki e-maila z fakturą do Stripe';
$string['privacy:metadata:stripe_invoices:invoiceid'] = 'ID faktury Stripe';
$string['privacy:metadata:stripe_invoices:paymentmethods'] = 'Metody płatności Stripe zapisane dla tej faktury';
$string['privacy:metadata:stripe_invoices:paymentmethodstatus'] = 'Stan przygotowania opcji płatności faktury';
$string['privacy:metadata:stripe_invoices:promotioncodeid'] = 'Kod promocyjny Stripe zastosowany do tej faktury';
$string['privacy:metadata:stripe_invoices:status'] = 'Stan procesu rozliczenia albo faktury';
$string['privacy:metadata:stripe_invoices:timeemailsent'] = 'Czas przyjęcia przez Stripe żądania wysłania faktury e-mailem';
$string['privacy:metadata:stripe_invoices:timeemailstarted'] = 'Czas pierwszej próby wysłania faktury e-mailem';
$string['privacy:metadata:stripe_invoices:userid'] = 'ID użytkownika Moodle';
$string['privacy:metadata:stripe_subscriptions'] = 'Przechowuje powiązanie subskrypcji w Moodle z obiektami subskrypcji w Stripe';
$string['privacy:metadata:stripe_subscriptions:delivered'] = 'Czy przyznano początkowy dostęp z subskrypcji';
$string['privacy:metadata:stripe_subscriptions:userid'] = 'ID użytkownika Moodle';
$string['product'] = 'Produkt';
$string['profilecat'] = 'Subskrypcje płatności Stripe';
$string['purchasereference'] = 'Zakup {$a->component} / {$a->paymentarea} / {$a->itemid}';
$string['purchaseunavailable_alreadyenrolled'] = 'Masz już aktywny dostęp, więc nie trzeba za niego ponownie płacić.';
$string['purchaseunavailable_alreadysubscribed'] = 'Masz już subskrypcję, więc nie trzeba kupować kolejnej. Poniżej sprawdzisz jej stan, a jeśli została anulowana, możesz ją wznowić do końca opłaconego okresu.';
$string['purchaseunavailable_coursehidden'] = 'Ten kurs nie jest już dostępny w sprzedaży.';
$string['purchaseunavailable_ended'] = 'Zapisy na ten kurs już się zakończyły, więc nie można go kupić.';
$string['purchaseunavailable_enroldisabled'] = 'Zapisy na ten kurs są zamknięte, więc nie można go kupić.';
$string['purchaseunavailable_enrolsuspended'] = 'Twój dostęp do tego kursu jest zawieszony, więc nie można go kupić. Skontaktuj się z administratorem serwisu.';
$string['purchaseunavailable_notstarted'] = 'Zapisy na ten kurs jeszcze się nie rozpoczęły, więc nie można go teraz kupić.';
$string['resumesubscription'] = 'Wznów';
$string['scheduledrenewal'] = 'Planowane odnowienie';
$string['secretkey'] = 'Klucz tajny';
$string['secretkey_help'] = 'Klucz tajny do uwierzytelniania w Stripe (sk_... lub klucz ograniczony rk_...).';
$string['sessionmismatch'] = 'Ta płatność nie dotyczy tego zakupu albo tego konta, więc dostęp nie został przyznany. Jeśli płatność została pobrana, skontaktuj się z administratorem serwisu.';
$string['status'] = 'Status';
$string['stripeaccount'] = 'ID konta Stripe';
$string['stripeaccount_help'] = 'Używane do brandingu strony płatności przy obciążeniach bezpośrednich (direct charges).';
$string['stripeinvoices'] = 'Faktury i potwierdzenia płatności Stripe';
$string['subscriptionactionerror'] = 'Nie udało się teraz zmienić subskrypcji. Spróbuj ponownie później albo skontaktuj się z administratorem serwisu.';
$string['subscriptionalreadycancelled'] = 'Ta subskrypcja była już anulowana. Jej status został zaktualizowany.';
$string['subscriptioncancelled'] = 'Subskrypcja została anulowana.';
$string['subscriptioncancelscheduled'] = 'Subskrypcja zakończy się {$a}. Do tego dnia masz dostęp do kursów i możesz ją wznowić na tej stronie.';
$string['subscriptiondeliveryfailed'] = 'Nie udało się dostarczyć zamówienia subskrypcji. Spróbuj ponownie albo skontaktuj się z administratorem serwisu.';
$string['subscriptionendson'] = 'Anulowana – aktywna do {$a}';
$string['subscriptionerror'] = 'Wystąpił błąd podczas tworzenia subskrypcji. Skontaktuj się z administratorem serwisu.';
$string['subscriptioninterval'] = 'Okres subskrypcji';
$string['subscriptioninvalid'] = 'Nie masz uprawnień do tej subskrypcji albo ona nie istnieje. W razie pytań skontaktuj się z administratorem serwisu.';
$string['subscriptionnotresumable'] = 'Ta subskrypcja już się zakończyła i nie można jej wznowić.';
$string['subscriptionperiod:custom'] = 'Własny';
$string['subscriptionperiod:daily'] = 'Codziennie';
$string['subscriptionperiod:every3months'] = 'Co 3 miesiące';
$string['subscriptionperiod:every6months'] = 'Co 6 miesięcy';
$string['subscriptionperiod:monthly'] = 'Co miesiąc';
$string['subscriptionperiod:weekly'] = 'Co tydzień';
$string['subscriptionperiod:yearly'] = 'Co rok';
$string['subscriptionresumed'] = 'Subskrypcja została wznowiona i odnowi się {$a}.';
$string['subscriptions'] = 'Subskrypcje';
$string['subscriptionssubheading'] = 'Na tej stronie znajdziesz wykupione subskrypcje. Możesz tu zmienić plan lub metodę płatności albo anulować subskrypcję – anulowana subskrypcja działa do końca opłaconego okresu i do tego dnia masz dostęp do kursów.';
$string['subscriptionstatus:active'] = 'Aktywna';
$string['subscriptionstatus:canceled'] = 'Anulowana';
$string['subscriptionstatus:incomplete'] = 'Niekompletna';
$string['subscriptionstatus:incomplete_expired'] = 'Wygasła';
$string['subscriptionstatus:past_due'] = 'Zaległa płatność';
$string['subscriptionstatus:paused'] = 'Wstrzymana';
$string['subscriptionstatus:trialing'] = 'Okres próbny';
$string['subscriptionstatus:unpaid'] = 'Nieopłacona';
$string['subscriptionsuccessful'] = 'Subskrypcja została aktywowana. Subskrypcjami Stripe możesz zarządzać na stronie swojego profilu.';
$string['task_reconcilesubscriptions'] = 'Uzgadnianie statusów subskrypcji ze Stripe';
$string['task_reconcilesubscriptions_incomplete'] = 'Nie udało się sprawdzić w Stripe {$a} subskrypcji – szczegóły w logu zadania.';
$string['taxbehavior:exclusive'] = 'Doliczany do ceny';
$string['taxbehavior:inclusive'] = 'Wliczony w cenę';
$string['taxmode'] = 'Tryb podatku';
$string['taxmode:automatic'] = 'Stripe Tax (automatyczny)';
$string['taxmode:manual'] = 'Ręczna stawka podatku';
$string['taxmode:none'] = 'Bez podatku';
$string['taxmode_help'] = 'Sposób naliczania VAT/podatku od płatności. Tryby wykluczają się wzajemnie (Stripe nie pozwala łączyć podatku automatycznego z ręcznymi stawkami):<br/>
<b>Bez podatku</b> – wtyczka nie dolicza podatku.<br/>
<b>Stripe Tax (automatyczny)</b> – Stripe oblicza podatek automatycznie na podstawie rejestracji podatkowych i lokalizacji klienta. Wymaga skonfigurowania Stripe Tax w panelu (adres sprzedawcy, rejestracje podatkowe i kod podatkowy produktu inny niż domyślny niepodlegający opodatkowaniu).<br/>
<b>Ręczna stawka podatku</b> – do każdej pozycji stosowana jest stała stawka utworzona w panelu Stripe (np. polski VAT 23%). To bezpłatna funkcja „Stawki podatkowe”, która nie wymaga Stripe Tax.';
$string['trialperiod'] = 'Okres próbny';
$string['trialperiod_help'] = 'Np. pierwszy okres jest bezpłatny. Jeśli subskrypcja zostanie utworzona 24 kwietnia, miesiąc jest bezpłatny, a rozliczenia zaczynają się 24 maja.<br/>
    Jeśli rozliczenie następuje na początku okresu (np. 1. dnia miesiąca), kwota proporcjonalna nie jest pobierana. Jeśli użytkownik zapisze się 24 kwietnia, kwiecień jest bezpłatny, a rozliczenia zaczynają się 1 maja.';
$string['updatepaymentmethod'] = 'Zmień metodę płatności';
$string['usedynamicpaymentmethods'] = 'Używaj dynamicznych metod płatności';
$string['usedynamicpaymentmethods_desc'] = 'Stripe sam wyświetla metody płatności włączone w panelu Stripe (Ustawienia &gt; Metody płatności), dobrane do waluty, kwoty i lokalizacji klienta. Gdy ta opcja jest włączona, poniższa lista „Metody płatności” jest ignorowana.';
$string['usedynamicpaymentmethods_help'] = 'Gdy opcja jest włączona, wtyczka nie wysyła do Stripe stałej listy metod płatności. Zamiast tego korzysta z metod włączonych i uporządkowanych w panelu Stripe. Dzięki temu można dodawać i usuwać metody (np. BLIK, P24, Apple Pay, Google Pay) bez zmiany ustawień wtyczki. Gdy opcja jest wyłączona, oferowane są tylko metody zaznaczone na liście „Metody płatności”.';
