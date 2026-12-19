import React from 'react';
import { type AdminlteTheme, cn, SOLID_THEME_CLASSES } from '../theme';

export interface AdminlteProfileWidgetProps {
    name: React.ReactNode;
    desc?: React.ReactNode;
    img?: string;
    cover?: string;
    theme?: AdminlteTheme;
    headerType?: 'default' | 'classic';
    layoutType?: 'modern' | 'classic';
    headerClass?: string;
    footerClass?: string;
    className?: string;
    children?: React.ReactNode;
}

export function ProfileWidget({
    name,
    desc,
    img,
    cover,
    theme = 'teal',
    layoutType = 'modern',
    headerClass,
    footerClass,
    className,
    children,
}: AdminlteProfileWidgetProps) {
    const isClassic = layoutType === 'classic';

    return (
        <section
            className={cn(
                'overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs dark:border-slate-800 dark:bg-slate-900',
                className,
            )}
        >
            {isClassic ? (
                <div
                    className={cn(
                        'flex items-center gap-3.5 px-4 py-4',
                        SOLID_THEME_CLASSES[theme],
                        headerClass,
                    )}
                >
                    {img && (
                        <img
                            src={img}
                            alt={typeof name === 'string' ? name : 'Avatar'}
                            className="h-14 w-14 shrink-0 rounded-full border-2 border-white/70 object-cover"
                        />
                    )}
                    <div className="min-w-0">
                        <h3 className="truncate text-base font-bold">{name}</h3>
                        {desc && <p className="truncate text-xs opacity-90">{desc}</p>}
                    </div>
                </div>
            ) : (
                <div>
                    <div
                        className={cn(
                            'relative h-24 px-4 pt-4',
                            !cover && SOLID_THEME_CLASSES[theme],
                            headerClass,
                        )}
                        style={
                            cover
                                ? {
                                      backgroundImage: `url(${cover})`,
                                      backgroundSize: 'cover',
                                      backgroundPosition: 'center',
                                  }
                                : undefined
                        }
                    >
                        <div className="relative z-10 text-white drop-shadow-xs">
                            <h3 className="truncate text-base font-bold">{name}</h3>
                            {desc && <p className="truncate text-xs opacity-90">{desc}</p>}
                        </div>
                    </div>

                    {img && (
                        <div className="-mt-9 flex justify-center">
                            <img
                                src={img}
                                alt={typeof name === 'string' ? name : 'Avatar'}
                                className="relative z-10 h-18 w-18 rounded-full border-4 border-white bg-white object-cover shadow-md dark:border-slate-900"
                            />
                        </div>
                    )}
                </div>
            )}

            {children && (
                <div
                    className={cn(
                        'px-4 py-3',
                        !isClassic && img ? 'pt-3' : '',
                        footerClass,
                    )}
                >
                    {children}
                </div>
            )}
        </section>
    );
}
