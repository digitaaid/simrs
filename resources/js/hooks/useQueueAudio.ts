import { useCallback, useEffect, useRef, useState } from 'react';

export interface QueueCallItem {
    huruf: string | null;
    angka: string | number;
    tujuan: 'pendaftaran' | 'poliklinik' | 'farmasi';
    kodepoli?: string | null;
}

function buildNumberTracks(baseRekaman: string, angka: string | number): string[] {
    const tracks: string[] = [];
    const n = parseInt(String(angka), 10);
    if (Number.isNaN(n) || n <= 0) {
        return tracks;
    }

    if (n < 10) {
        tracks.push(`${baseRekaman}/${n}.mp3`);
    } else if (n === 10) {
        tracks.push(`${baseRekaman}/sepuluh.mp3`);
    } else if (n === 11) {
        tracks.push(`${baseRekaman}/sebelas.mp3`);
    } else if (n < 20) {
        tracks.push(`${baseRekaman}/${n - 10}.mp3`, `${baseRekaman}/belas.mp3`);
    } else if (n < 100) {
        const puluh = Math.floor(n / 10);
        const satuan = n % 10;
        tracks.push(`${baseRekaman}/${puluh}.mp3`, `${baseRekaman}/puluh.mp3`);
        if (satuan > 0) {
            tracks.push(`${baseRekaman}/${satuan}.mp3`);
        }
    } else if (n === 100) {
        tracks.push(`${baseRekaman}/seratus.wav`);
    } else if (n < 200) {
        tracks.push(`${baseRekaman}/seratus.wav`, ...buildNumberTracks(baseRekaman, n - 100));
    } else if (n < 1000) {
        const ratus = Math.floor(n / 100);
        const sisa = n % 100;
        tracks.push(`${baseRekaman}/${ratus}.mp3`, `${baseRekaman}/ratus.wav`);
        if (sisa > 0) {
            tracks.push(...buildNumberTracks(baseRekaman, sisa));
        }
    }

    return tracks;
}

export function useQueueAudio(baseRekaman: string, storageKey: string) {
    const [soundEnabled, setSoundEnabled] = useState(false);
    const soundEnabledRef = useRef(false);
    const queueRef = useRef<QueueCallItem[]>([]);
    const isSpeakingRef = useRef(false);
    const bellRef = useRef<HTMLAudioElement | null>(null);

    const applySoundState = useCallback(
        (enabled: boolean) => {
            soundEnabledRef.current = enabled;
            setSoundEnabled(enabled);
            if (!enabled) {
                queueRef.current = [];
            }
            try {
                window.localStorage.setItem(storageKey, enabled ? '1' : '0');
            } catch {
                // Abaikan error localStorage pada mode private/sandbox
            }
        },
        [storageKey],
    );

    const unlockAudio = useCallback(() => {
        if (soundEnabledRef.current) {
            return;
        }
        const bell = bellRef.current;
        if (bell) {
            bell.muted = true;
            const playPromise = bell.play();
            if (playPromise !== undefined) {
                playPromise
                    .then(() => {
                        bell.pause();
                        bell.currentTime = 0;
                        bell.muted = false;
                        applySoundState(true);
                    })
                    .catch(() => {
                        bell.muted = false;
                    });
                return;
            }
        }
        applySoundState(true);
    }, [applySoundState]);

    const toggleSound = useCallback(() => {
        if (!soundEnabledRef.current) {
            unlockAudio();
            applySoundState(true);
        } else {
            applySoundState(false);
        }
    }, [applySoundState, unlockAudio]);

    useEffect(() => {
        try {
            if (window.localStorage.getItem(storageKey) === '1') {
                const bell = bellRef.current;
                if (bell) {
                    bell.muted = true;
                    bell.play()
                        .then(() => {
                            bell.pause();
                            bell.currentTime = 0;
                            bell.muted = false;
                            applySoundState(true);
                        })
                        .catch(() => {
                            bell.muted = false;
                        });
                }
            }
        } catch {
            // Abaikan error localStorage
        }

        const handleFirstInteraction = () => {
            unlockAudio();
        };

        window.addEventListener('click', handleFirstInteraction, { once: true });
        window.addEventListener('touchstart', handleFirstInteraction, { once: true });
        window.addEventListener('keydown', handleFirstInteraction, { once: true });

        return () => {
            window.removeEventListener('click', handleFirstInteraction);
            window.removeEventListener('touchstart', handleFirstInteraction);
            window.removeEventListener('keydown', handleFirstInteraction);
        };
    }, [applySoundState, storageKey, unlockAudio]);

    const playNextTrack = useCallback((tracks: string[], idx: number, onDone: () => void) => {
        if (idx >= tracks.length) {
            onDone();
            return;
        }
        const audio = new Audio(tracks[idx]);
        audio.onended = () => playNextTrack(tracks, idx + 1, onDone);
        audio.onerror = () => playNextTrack(tracks, idx + 1, onDone);
        audio.play().catch(() => onDone());
    }, []);

    const processQueue = useCallback(() => {
        if (isSpeakingRef.current || queueRef.current.length === 0) {
            return;
        }
        if (!soundEnabledRef.current) {
            queueRef.current = [];
            return;
        }

        const item = queueRef.current.shift();
        if (!item) {
            return;
        }

        isSpeakingRef.current = true;
        const tracks: string[] = [
            `${baseRekaman}/Airport_Bell.mp3`,
            `${baseRekaman}/panggilannomorantrian.mp3`,
        ];

        if (item.huruf && item.huruf !== '-') {
            tracks.push(`${baseRekaman}/huruf/${item.huruf}.mp3`);
        }

        tracks.push(...buildNumberTracks(baseRekaman, item.angka));

        if (item.tujuan === 'pendaftaran') {
            tracks.push(`${baseRekaman}/diloketpendaftaran.mp3`);
        } else if (item.tujuan === 'farmasi') {
            tracks.push(`${baseRekaman}/difarmasi.mp3`);
        } else if (item.kodepoli && item.kodepoli !== '-') {
            tracks.push(`${baseRekaman}/poliklinik/${item.kodepoli}.mp3`);
        } else {
            tracks.push(`${baseRekaman}/dipoliklinik.mp3`);
        }

        playNextTrack(tracks, 0, () => {
            isSpeakingRef.current = false;
            window.setTimeout(processQueue, 350);
        });
    }, [baseRekaman, playNextTrack]);

    const enqueueCall = useCallback(
        (item: QueueCallItem) => {
            if (!soundEnabledRef.current) {
                return;
            }
            queueRef.current.push(item);
            processQueue();
        },
        [processQueue],
    );

    return {
        bellRef,
        soundEnabled,
        unlockAudio,
        toggleSound,
        enqueueCall,
    };
}
