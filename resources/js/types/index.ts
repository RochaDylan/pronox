import type { Component } from 'vue';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavItem {
    title: string;
    href: string;
    icon?: Component;
    isActive?: boolean;
}

export interface SharedData {
    name: string;
    quote: { message: string; author: string };
    auth: Auth;
    ziggy: {
        location: string;
        url: string;
        port: null | number;
        defaults: Record<string, unknown>;
        routes: Record<string, string>;
    };
}

export interface User {
    id: number;
    name: string;
    email: string;
    avatar?: string;
    role: 'admin' | 'user';
    points: number;
    predictions_count?: number;
    email_verified_at: string | null;
    created_at: string;
    updated_at: string;
    pivot?: {
        role: 'admin' | 'member';
        points: number;
    };
    exactScore?: number;
}

export interface UserStats {
    points: number,
    rank: number,
    exactScore: number,
}

export interface Game {
    id: number,
    api_id: number;
    competition_id: number;
    competition?: {id: number; name: string}
    home_team: string;
    away_team: string;
    home_team_logo: string | null;
    away_team_logo: string | null;
    status: 'scheduled' | 'live' | 'finished' | 'postponed' | 'cancelled';
    kickoff_at: string;
    home_score: number | null;
    away_score: number | null;
    predictions?: Prediction[];
    predictions_count?: number;
}

export interface Group {
    id: number;
    name: string;
    description: string | null;
    visibility: 'public' | 'private';
    invitation_code: string;
    competition_id: number;
    created_at: string;
    pivot?: {
        role: 'admin' | 'member';
        points: number;
    };
    users_count?: number;
    competition?: Competition;
    creator?: User;
    users?: User[];
    position?: number;
}

export interface GameStats {
    home: number,
    away: number,
    draw: number,
    exact: number,
    points: number,
    total: number
}

export interface Prediction {
    id: number,
    home_score: number,
    away_score: number,
    points: number | null,
    user?: User;
}

export interface UserPredictions {
    id: number,
    home_score: number,
    away_score: number,
    points: number | null,
    game: Game;
}

export interface Competition {
    id: number;
    name: string;
    country: string;
    games_count?: number;
    points?: number;
}

export interface Paginated<T> {
    data: T[];
    current_page: number;
    last_page: number;
    prev_page_url: string | null;
    next_page_url: string | null;
    total: number;
}
export type BreadcrumbItemType = BreadcrumbItem;
