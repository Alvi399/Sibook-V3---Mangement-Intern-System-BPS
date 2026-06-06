// Ziggy route() global type declaration
declare function route(name: string, params?: any, absolute?: boolean): string;
declare function route(): {
    current: (name?: string, params?: any) => boolean;
};
