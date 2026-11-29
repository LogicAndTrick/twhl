import { getReactionDataForElement } from '../boot/reactions';

export type User = {
    id: number;
    name: string;
    avatar_inline: string;
};

type UserCache = Record<number, User>;

function getUserFromAvatarElement(el: HTMLSpanElement): User | null {
    const userId = el.dataset.userId ?? el.querySelector('a')?.href.split('/').pop();
    const id = parseInt(userId ?? '', 10);
    if (!Number.isInteger(id) || id <= 0) return null;

    const name = (el.title || el.querySelector('.name')?.textContent || el.querySelector('img')?.alt || '').trim();
    if (!name) return null;

    const [avFile, avCustom] = [el.dataset.avatarFile, el.dataset.avatarCustom];
    const avatar =
        avFile && avCustom
            ? `/${avCustom == '1' ? 'uploads' : 'images'}/avatars/inline/${avFile}`
            : el.querySelector('img')?.src.replace(/\/(full|small)\//gi, '/inline/');
    if (!avatar || !avatar.length) return null;

    return { id, name, avatar_inline: avatar };
}

function getUsersFromDocument(): UserCache {
    const users: UserCache = {};

    // store the user avatars on the page in memory
    document.querySelectorAll<HTMLSpanElement>('span.avatar').forEach((el) => {
        const user = getUserFromAvatarElement(el);
        if (user) users[user.id] = user;
    });

    // also grab users from any reaction data on the page
    document.querySelectorAll<HTMLElement>('[data-reaction-type][data-reaction-entity-id]').forEach((el) => {
        const data = getReactionDataForElement(el);
        if (!data) return;
        for (const r of data) users[r.user_id] = r.user;
    });

    return users;
}

let cachedUsers: UserCache | null = null;
function getCachedUsers(): UserCache {
    if (!cachedUsers) cachedUsers = getUsersFromDocument();
    return cachedUsers;
}

async function callUserApi(url: string): Promise<User[]> {
    try {
        const response = await fetch(url);
        const data: unknown = await response.json();
        if (!response.ok || !data) return [];

        let users: User[];
        if (Array.isArray(data)) users = data;
        else if (typeof data === 'object') users = [data as User];
        else users = [];

        const cache = getCachedUsers();
        for (const u of users) cache[u.id] = u;
        return users;
    } catch {
        return [];
    }
}

/** Search for users by name */
export async function searchUsers(filter: string, limit: number): Promise<Array<User>> {
    filter = filter.toLowerCase();
    const users = getCachedUsers();
    const matching = Object.values(users).filter((user) => user.name.toLowerCase().includes(filter));
    if (matching.length < limit && filter.length > 0) {
        const search = await callUserApi(window.urls.api.users + '?filter=' + encodeURIComponent(filter) + '&count=' + limit);
        const existingIds = new Set(matching.map((x) => x.id));
        for (const x of search) {
            if (existingIds.has(x.id)) continue;
            existingIds.add(x.id);
            matching.push(x);
        }
    }
    if (matching.length > limit) matching.splice(limit);
    return matching;
}

/** Get a list of users by ID */
export async function getUsersById(ids: number[]): Promise<User[]> {
    const users = getCachedUsers();
    const result: User[] = [];
    const missingIds: number[] = [];

    for (const id of ids) {
        if (users[id]) result.push(users[id]);
        else missingIds.push(id);
    }

    if (missingIds.length > 0) {
        if (missingIds.length > 25) missingIds.splice(25); // don't get an unreasonable number of users
        const search = await callUserApi(window.urls.api.users + '?ids=' + missingIds.join(','));
        result.push(...search);
    }

    return result;
}

/** Get a list of users by their names */
export async function getUsersByName(names: string[]): Promise<User[]> {
    const users = getCachedUsers();
    const usersArray = Object.values(users);
    const result: User[] = [];
    const missingNames: string[] = [];

    for (const nm of names) {
        const name = nm.toLowerCase().trim();
        const user = usersArray.find((u) => u.name.toLowerCase().trim() === name);
        if (user) result.push(user);
        else missingNames.push(name);
    }

    if (missingNames.length > 0) {
        if (missingNames.length > 25) missingNames.splice(25); // don't get an unreasonable number of users
        const params = new URLSearchParams();
        for (const name of missingNames) params.append('name[]', name);
        const search = await callUserApi(window.urls.api.users + '?' + params.toString());
        result.push(...search);
    }

    return result;
}
