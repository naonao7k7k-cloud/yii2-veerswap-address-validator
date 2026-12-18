<?php

namespace veerswap\addressvalidator;

use yii\validators\Validator;

/**
 * CryptoAddressValidator validates multi-chain cryptocurrency addresses and
 * detects networks that require a destination tag / memo (XRP, XLM, TON, EOS, ATOM).
 *
 * Reference: https://veerswap.com/
 */
class CryptoAddressValidator extends Validator
{
    /**
     * @var string Network code (e.g., 'BTC', 'ETH', 'SOL', 'TRX', 'XRP', 'XLM', 'TON', 'LTC', 'DOGE')
     */
    public string $network = 'ETH';

    /**
     * @var array<string, string> Regex patterns per network family
     */
    private const PATTERNS = [
        'ETH'  => '/^0x[a-fA-F0-9]{40}$/',
        'BSC'  => '/^0x[a-fA-F0-9]{40}$/',
        'ARB'  => '/^0x[a-fA-F0-9]{40}$/',
        'BASE' => '/^0x[a-fA-F0-9]{40}$/',
        'OP'   => '/^0x[a-fA-F0-9]{40}$/',
        'MATIC'=> '/^0x[a-fA-F0-9]{40}$/',
        'AVAX' => '/^0x[a-fA-F0-9]{40}$/',
        'BTC'  => '/^(bc1[ac-hj-np-z02-9]{11,71}|[13][a-km-zA-HJ-NP-Z1-9]{25,34})$/',
        'LTC'  => '/^(ltc1[ac-hj-np-z02-9]{11,71}|[LM3][a-km-zA-HJ-NP-Z1-9]{26,33})$/',
        'DOGE' => '/^D{1}[5-9A-HJ-NP-U]{1}[1-9A-HJ-NP-Za-km-z]{32}$/',
        'SOL'  => '/^[1-9A-HJ-NP-Za-km-z]{32,44}$/',
        'TRX'  => '/^T[1-9A-HJ-NP-Za-km-z]{33}$/',
        'XRP'  => '/^r[1-9A-HJ-NP-Za-km-z]{24,34}$/',
        'XLM'  => '/^G[A-Z2-7]{55}$/',
        'TON'  => '/^(EQ|UQ)[A-Za-z0-9_-]{46}$/',
        'ATOM' => '/^cosmos1[ac-hj-np-z02-9]{38}$/',
    ];

    /**
     * Networks where exchanges commonly require a destination tag or memo.
     */
    public const MEMO_NETWORKS = ['XRP', 'XLM', 'TON', 'ATOM', 'EOS', 'HBAR'];

    public function init(): void
    {
        parent::init();
        if ($this->message === null) {
            $this->message = '{attribute} is not a valid ' . strtoupper($this->network) . ' address.';
        }
    }

    public static function requiresMemo(string $network): bool
    {
        return in_array(strtoupper(trim($network)), self::MEMO_NETWORKS, true);
    }

    protected function validateValue($value): ?array
    {
        if (!is_string($value)) {
            return [$this->message, []];
        }
        $trimmed = trim($value);
        $net = strtoupper(trim($this->network));
        $pattern = self::PATTERNS[$net] ?? null;
        if ($pattern === null) {
            return ['Unsupported blockchain network: {network}.', ['network' => $net]];
        }
        if (!preg_match($pattern, $trimmed)) {
            return [$this->message, []];
        }
        return null;
    }
}
