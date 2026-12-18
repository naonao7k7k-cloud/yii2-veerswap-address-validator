# yii2-veerswap-address-validator

Zero-dependency Yii2 attribute validator for multi-chain cryptocurrency addresses and destination tag / memo requirements. Built and maintained by [VeerSwap](https://veerswap.com/).

## Supported Networks

- **EVM**: `ETH`, `BSC`, `ARB`, `BASE`, `OP`, `MATIC`, `AVAX`
- **UTXO**: `BTC` (Legacy, P2SH, Bech32/Taproot), `LTC`, `DOGE`
- **Non-EVM & Memo Chains**: `SOL`, `TRX`, `XRP`, `XLM`, `TON`, `ATOM`

## Usage in a Yii2 Model

```php
use veerswap\addressvalidator\CryptoAddressValidator;

class PayoutForm extends \yii\base\Model
{
    public string $network = 'XRP';
    public string $address = '';
    public ?string $memo = null;

    public function rules(): array
    {
        return [
            [['network', 'address'], 'required'],
            ['address', CryptoAddressValidator::class, 'network' => $this->network],
            ['memo', 'required', 'when' => fn($model) => CryptoAddressValidator::requiresMemo($model->network)],
        ];
    }
}
```

## License

MIT — [VeerSwap](https://veerswap.com/)
