<?php

namespace App\Exceptions;

use DomainException;

/** Dilempar saat peserta mengirim jawaban setelah waktu ujian habis. */
class AttemptClosedException extends DomainException
{
}
