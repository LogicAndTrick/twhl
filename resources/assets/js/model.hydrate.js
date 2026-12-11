/** Perform an in-place hydrate of the object and return true if it is a valid instance of ApiKey */
export function hydrateApiKey(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // user_id : number
    if ('user_id' in obj) {
        const user_id = obj['user_id'];
        if (user_id !== null && user_id !== undefined) {
            if (typeof user_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // key : string
    if ('key' in obj) {
        const key = obj['key'];
        if (key !== null && key !== undefined) {
            if (typeof key !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // app : string
    if ('app' in obj) {
        const app = obj['app'];
        if (app !== null && app !== undefined) {
            if (typeof app !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // created_at : Date
    if ('created_at' in obj) {
        const created_at = obj['created_at'];
        if (created_at !== null && created_at !== undefined) {
            if (typeof created_at !== 'string')
                return false;
            obj['created_at'] = new Date(Date.parse(created_at));
        }
        else
            obj['created_at'] = null;
    }
    else
        obj['created_at'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Ban */
export function hydrateBan(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Permission */
export function hydratePermission(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // description : string
    if ('description' in obj) {
        const description = obj['description'];
        if (description !== null && description !== undefined) {
            if (typeof description !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // is_default : boolean
    if ('is_default' in obj) {
        const is_default = obj['is_default'];
        if (is_default !== null && is_default !== undefined) {
            if (typeof is_default !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of User */
export function hydrateUser(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // avatar_custom : boolean
    if ('avatar_custom' in obj) {
        const avatar_custom = obj['avatar_custom'];
        if (avatar_custom !== null && avatar_custom !== undefined) {
            if (typeof avatar_custom !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // avatar_file : string
    if ('avatar_file' in obj) {
        const avatar_file = obj['avatar_file'];
        if (avatar_file !== null && avatar_file !== undefined) {
            if (typeof avatar_file !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // title_custom : boolean
    if ('title_custom' in obj) {
        const title_custom = obj['title_custom'];
        if (title_custom !== null && title_custom !== undefined) {
            if (typeof title_custom !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // title_text : string
    if ('title_text' in obj) {
        const title_text = obj['title_text'];
        if (title_text !== null && title_text !== undefined) {
            if (typeof title_text !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // avatar_full : string
    if ('avatar_full' in obj) {
        const avatar_full = obj['avatar_full'];
        if (avatar_full !== null && avatar_full !== undefined) {
            if (typeof avatar_full !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // avatar_small : string
    if ('avatar_small' in obj) {
        const avatar_small = obj['avatar_small'];
        if (avatar_small !== null && avatar_small !== undefined) {
            if (typeof avatar_small !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // avatar_inline : string
    if ('avatar_inline' in obj) {
        const avatar_inline = obj['avatar_inline'];
        if (avatar_inline !== null && avatar_inline !== undefined) {
            if (typeof avatar_inline !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // last_login_time : Date
    if ('last_login_time' in obj) {
        const last_login_time = obj['last_login_time'];
        if (last_login_time !== null && last_login_time !== undefined) {
            if (typeof last_login_time !== 'string')
                return false;
            obj['last_login_time'] = new Date(Date.parse(last_login_time));
        }
        else
            obj['last_login_time'] = null;
    }
    else
        obj['last_login_time'] = null;
    // last_access_time : Date
    if ('last_access_time' in obj) {
        const last_access_time = obj['last_access_time'];
        if (last_access_time !== null && last_access_time !== undefined) {
            if (typeof last_access_time !== 'string')
                return false;
            obj['last_access_time'] = new Date(Date.parse(last_access_time));
        }
        else
            obj['last_access_time'] = null;
    }
    else
        obj['last_access_time'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of UserNameHistory */
export function hydrateUserNameHistory(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of UserNotification */
export function hydrateUserNotification(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of UserNotificationDetails */
export function hydrateUserNotificationDetails(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of UserPermission */
export function hydrateUserPermission(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of UserSubscription */
export function hydrateUserSubscription(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of UserSubscriptionDetails */
export function hydrateUserSubscriptionDetails(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Comment */
export function hydrateComment(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // user_id : number
    if ('user_id' in obj) {
        const user_id = obj['user_id'];
        if (user_id !== null && user_id !== undefined) {
            if (typeof user_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // article_id : number
    if ('article_id' in obj) {
        const article_id = obj['article_id'];
        if (article_id !== null && article_id !== undefined) {
            if (typeof article_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // article_type : string
    if ('article_type' in obj) {
        const article_type = obj['article_type'];
        if (article_type !== null && article_type !== undefined) {
            if (typeof article_type !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_text : string
    if ('content_text' in obj) {
        const content_text = obj['content_text'];
        if (content_text !== null && content_text !== undefined) {
            if (typeof content_text !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_html : string
    if ('content_html' in obj) {
        const content_html = obj['content_html'];
        if (content_html !== null && content_html !== undefined) {
            if (typeof content_html !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // created_at : Date
    if ('created_at' in obj) {
        const created_at = obj['created_at'];
        if (created_at !== null && created_at !== undefined) {
            if (typeof created_at !== 'string')
                return false;
            obj['created_at'] = new Date(Date.parse(created_at));
        }
        else
            obj['created_at'] = null;
    }
    else
        obj['created_at'] = null;
    // updated_at : Date
    if ('updated_at' in obj) {
        const updated_at = obj['updated_at'];
        if (updated_at !== null && updated_at !== undefined) {
            if (typeof updated_at !== 'string')
                return false;
            obj['updated_at'] = new Date(Date.parse(updated_at));
        }
        else
            obj['updated_at'] = null;
    }
    else
        obj['updated_at'] = null;
    // comment_metas : CommentMeta[]
    if ('comment_metas' in obj) {
        const comment_metas = obj['comment_metas'];
        if (comment_metas !== null && comment_metas !== undefined) {
            if (typeof comment_metas !== 'object')
                return false;
            if (!Array.isArray(comment_metas))
                return false;
            if (!comment_metas.every(hydrateCommentMeta))
                return false;
        }
        else
            obj['comment_metas'] = null;
    }
    else
        obj['comment_metas'] = null;
    // user : User
    if ('user' in obj) {
        const user = obj['user'];
        if (user !== null && user !== undefined) {
            if (typeof user !== 'object')
                return false;
            if (!hydrateUser(user))
                return false;
        }
        else
            obj['user'] = null;
    }
    else
        obj['user'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CommentArticle */
export function hydrateCommentArticle(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CommentDetail */
export function hydrateCommentDetail(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // user_id : number
    if ('user_id' in obj) {
        const user_id = obj['user_id'];
        if (user_id !== null && user_id !== undefined) {
            if (typeof user_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // article_id : number
    if ('article_id' in obj) {
        const article_id = obj['article_id'];
        if (article_id !== null && article_id !== undefined) {
            if (typeof article_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // article_type : string
    if ('article_type' in obj) {
        const article_type = obj['article_type'];
        if (article_type !== null && article_type !== undefined) {
            if (typeof article_type !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_text : string
    if ('content_text' in obj) {
        const content_text = obj['content_text'];
        if (content_text !== null && content_text !== undefined) {
            if (typeof content_text !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_html : string
    if ('content_html' in obj) {
        const content_html = obj['content_html'];
        if (content_html !== null && content_html !== undefined) {
            if (typeof content_html !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // created_at : Date
    if ('created_at' in obj) {
        const created_at = obj['created_at'];
        if (created_at !== null && created_at !== undefined) {
            if (typeof created_at !== 'string')
                return false;
            obj['created_at'] = new Date(Date.parse(created_at));
        }
        else
            obj['created_at'] = null;
    }
    else
        obj['created_at'] = null;
    // updated_at : Date
    if ('updated_at' in obj) {
        const updated_at = obj['updated_at'];
        if (updated_at !== null && updated_at !== undefined) {
            if (typeof updated_at !== 'string')
                return false;
            obj['updated_at'] = new Date(Date.parse(updated_at));
        }
        else
            obj['updated_at'] = null;
    }
    else
        obj['updated_at'] = null;
    // comment_metas : CommentMeta[]
    if ('comment_metas' in obj) {
        const comment_metas = obj['comment_metas'];
        if (comment_metas !== null && comment_metas !== undefined) {
            if (typeof comment_metas !== 'object')
                return false;
            if (!Array.isArray(comment_metas))
                return false;
            if (!comment_metas.every(hydrateCommentMeta))
                return false;
        }
        else
            obj['comment_metas'] = null;
    }
    else
        obj['comment_metas'] = null;
    // user : User
    if ('user' in obj) {
        const user = obj['user'];
        if (user !== null && user !== undefined) {
            if (typeof user !== 'object')
                return false;
            if (!hydrateUser(user))
                return false;
        }
        else
            obj['user'] = null;
    }
    else
        obj['user'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CommentMeta */
export function hydrateCommentMeta(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // comment_id : number
    if ('comment_id' in obj) {
        const comment_id = obj['comment_id'];
        if (comment_id !== null && comment_id !== undefined) {
            if (typeof comment_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // key : string
    if ('key' in obj) {
        const key = obj['key'];
        if (key !== null && key !== undefined) {
            if (typeof key !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // value : string
    if ('value' in obj) {
        const value = obj['value'];
        if (value !== null && value !== undefined) {
            if (typeof value !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Competition */
export function hydrateCompetition(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // status_id : number
    if ('status_id' in obj) {
        const status_id = obj['status_id'];
        if (status_id !== null && status_id !== undefined) {
            if (typeof status_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // type_id : number
    if ('type_id' in obj) {
        const type_id = obj['type_id'];
        if (type_id !== null && type_id !== undefined) {
            if (typeof type_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // judge_type_id : number
    if ('judge_type_id' in obj) {
        const judge_type_id = obj['judge_type_id'];
        if (judge_type_id !== null && judge_type_id !== undefined) {
            if (typeof judge_type_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // brief_text : string
    if ('brief_text' in obj) {
        const brief_text = obj['brief_text'];
        if (brief_text !== null && brief_text !== undefined) {
            if (typeof brief_text !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // brief_html : string
    if ('brief_html' in obj) {
        const brief_html = obj['brief_html'];
        if (brief_html !== null && brief_html !== undefined) {
            if (typeof brief_html !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // brief_attachment : string
    if ('brief_attachment' in obj) {
        const brief_attachment = obj['brief_attachment'];
        if (brief_attachment !== null && brief_attachment !== undefined) {
            if (typeof brief_attachment !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // open_date : Date
    if ('open_date' in obj) {
        const open_date = obj['open_date'];
        if (open_date !== null && open_date !== undefined) {
            if (typeof open_date !== 'string')
                return false;
            obj['open_date'] = new Date(Date.parse(open_date));
        }
        else
            return false;
    }
    else
        return false;
    // close_date : Date
    if ('close_date' in obj) {
        const close_date = obj['close_date'];
        if (close_date !== null && close_date !== undefined) {
            if (typeof close_date !== 'string')
                return false;
            obj['close_date'] = new Date(Date.parse(close_date));
        }
        else
            return false;
    }
    else
        return false;
    // voting_close_date : Date
    if ('voting_close_date' in obj) {
        const voting_close_date = obj['voting_close_date'];
        if (voting_close_date !== null && voting_close_date !== undefined) {
            if (typeof voting_close_date !== 'string')
                return false;
            obj['voting_close_date'] = new Date(Date.parse(voting_close_date));
        }
        else
            obj['voting_close_date'] = null;
    }
    else
        obj['voting_close_date'] = null;
    // results_intro_text : string
    if ('results_intro_text' in obj) {
        const results_intro_text = obj['results_intro_text'];
        if (results_intro_text !== null && results_intro_text !== undefined) {
            if (typeof results_intro_text !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // results_intro_html : string
    if ('results_intro_html' in obj) {
        const results_intro_html = obj['results_intro_html'];
        if (results_intro_html !== null && results_intro_html !== undefined) {
            if (typeof results_intro_html !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // results_outro_text : string
    if ('results_outro_text' in obj) {
        const results_outro_text = obj['results_outro_text'];
        if (results_outro_text !== null && results_outro_text !== undefined) {
            if (typeof results_outro_text !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // results_outro_html : string
    if ('results_outro_html' in obj) {
        const results_outro_html = obj['results_outro_html'];
        if (results_outro_html !== null && results_outro_html !== undefined) {
            if (typeof results_outro_html !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // created_at : Date
    if ('created_at' in obj) {
        const created_at = obj['created_at'];
        if (created_at !== null && created_at !== undefined) {
            if (typeof created_at !== 'string')
                return false;
            obj['created_at'] = new Date(Date.parse(created_at));
        }
        else
            obj['created_at'] = null;
    }
    else
        obj['created_at'] = null;
    // updated_at : Date
    if ('updated_at' in obj) {
        const updated_at = obj['updated_at'];
        if (updated_at !== null && updated_at !== undefined) {
            if (typeof updated_at !== 'string')
                return false;
            obj['updated_at'] = new Date(Date.parse(updated_at));
        }
        else
            obj['updated_at'] = null;
    }
    else
        obj['updated_at'] = null;
    // status : CompetitionStatus
    if ('status' in obj) {
        const status = obj['status'];
        if (status !== null && status !== undefined) {
            if (typeof status !== 'object')
                return false;
            if (!hydrateCompetitionStatus(status))
                return false;
        }
        else
            obj['status'] = null;
    }
    else
        obj['status'] = null;
    // type : CompetitionType
    if ('type' in obj) {
        const type = obj['type'];
        if (type !== null && type !== undefined) {
            if (typeof type !== 'object')
                return false;
            if (!hydrateCompetitionType(type))
                return false;
        }
        else
            obj['type'] = null;
    }
    else
        obj['type'] = null;
    // judge_type : CompetitionJudgeType
    if ('judge_type' in obj) {
        const judge_type = obj['judge_type'];
        if (judge_type !== null && judge_type !== undefined) {
            if (typeof judge_type !== 'object')
                return false;
            if (!hydrateCompetitionJudgeType(judge_type))
                return false;
        }
        else
            obj['judge_type'] = null;
    }
    else
        obj['judge_type'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CompetitionEngine */
export function hydrateCompetitionEngine(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CompetitionEntry */
export function hydrateCompetitionEntry(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // competition_id : number
    if ('competition_id' in obj) {
        const competition_id = obj['competition_id'];
        if (competition_id !== null && competition_id !== undefined) {
            if (typeof competition_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // user_id : number
    if ('user_id' in obj) {
        const user_id = obj['user_id'];
        if (user_id !== null && user_id !== undefined) {
            if (typeof user_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // title : string
    if ('title' in obj) {
        const title = obj['title'];
        if (title !== null && title !== undefined) {
            if (typeof title !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CompetitionEntryScreenshot */
export function hydrateCompetitionEntryScreenshot(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CompetitionEntryVote */
export function hydrateCompetitionEntryVote(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CompetitionJudge */
export function hydrateCompetitionJudge(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CompetitionJudgeType */
export function hydrateCompetitionJudgeType(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CompetitionRestriction */
export function hydrateCompetitionRestriction(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // group_id : number
    if ('group_id' in obj) {
        const group_id = obj['group_id'];
        if (group_id !== null && group_id !== undefined) {
            if (typeof group_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_text : string
    if ('content_text' in obj) {
        const content_text = obj['content_text'];
        if (content_text !== null && content_text !== undefined) {
            if (typeof content_text !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_html : string
    if ('content_html' in obj) {
        const content_html = obj['content_html'];
        if (content_html !== null && content_html !== undefined) {
            if (typeof content_html !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // group : CompetitionRestrictionGroup
    if ('group' in obj) {
        const group = obj['group'];
        if (group !== null && group !== undefined) {
            if (typeof group !== 'object')
                return false;
            if (!hydrateCompetitionRestrictionGroup(group))
                return false;
        }
        else
            obj['group'] = null;
    }
    else
        obj['group'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CompetitionRestrictionGroup */
export function hydrateCompetitionRestrictionGroup(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // title : string
    if ('title' in obj) {
        const title = obj['title'];
        if (title !== null && title !== undefined) {
            if (typeof title !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // is_multiple : boolean
    if ('is_multiple' in obj) {
        const is_multiple = obj['is_multiple'];
        if (is_multiple !== null && is_multiple !== undefined) {
            if (typeof is_multiple !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CompetitionResult */
export function hydrateCompetitionResult(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // competition_id : number
    if ('competition_id' in obj) {
        const competition_id = obj['competition_id'];
        if (competition_id !== null && competition_id !== undefined) {
            if (typeof competition_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // user_id : number
    if ('user_id' in obj) {
        const user_id = obj['user_id'];
        if (user_id !== null && user_id !== undefined) {
            if (typeof user_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // entry_id : number
    if ('entry_id' in obj) {
        const entry_id = obj['entry_id'];
        if (entry_id !== null && entry_id !== undefined) {
            if (typeof entry_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // rank : number
    if ('rank' in obj) {
        const rank = obj['rank'];
        if (rank !== null && rank !== undefined) {
            if (typeof rank !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_text : string
    if ('content_text' in obj) {
        const content_text = obj['content_text'];
        if (content_text !== null && content_text !== undefined) {
            if (typeof content_text !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_html : string
    if ('content_html' in obj) {
        const content_html = obj['content_html'];
        if (content_html !== null && content_html !== undefined) {
            if (typeof content_html !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CompetitionRule */
export function hydrateCompetitionRule(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CompetitionStatus */
export function hydrateCompetitionStatus(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of CompetitionType */
export function hydrateCompetitionType(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Engine */
export function hydrateEngine(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // orderindex : number
    if ('orderindex' in obj) {
        const orderindex = obj['orderindex'];
        if (orderindex !== null && orderindex !== undefined) {
            if (typeof orderindex !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Forum */
export function hydrateForum(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // slug : string
    if ('slug' in obj) {
        const slug = obj['slug'];
        if (slug !== null && slug !== undefined) {
            if (typeof slug !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // description : string
    if ('description' in obj) {
        const description = obj['description'];
        if (description !== null && description !== undefined) {
            if (typeof description !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // stat_threads : number
    if ('stat_threads' in obj) {
        const stat_threads = obj['stat_threads'];
        if (stat_threads !== null && stat_threads !== undefined) {
            if (typeof stat_threads !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // stat_posts : number
    if ('stat_posts' in obj) {
        const stat_posts = obj['stat_posts'];
        if (stat_posts !== null && stat_posts !== undefined) {
            if (typeof stat_posts !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // last_post_id : number
    if ('last_post_id' in obj) {
        const last_post_id = obj['last_post_id'];
        if (last_post_id !== null && last_post_id !== undefined) {
            if (typeof last_post_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // order_index : number
    if ('order_index' in obj) {
        const order_index = obj['order_index'];
        if (order_index !== null && order_index !== undefined) {
            if (typeof order_index !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // last_post : ForumPost
    if ('last_post' in obj) {
        const last_post = obj['last_post'];
        if (last_post !== null && last_post !== undefined) {
            if (typeof last_post !== 'object')
                return false;
            if (!hydrateForumPost(last_post))
                return false;
        }
        else
            obj['last_post'] = null;
    }
    else
        obj['last_post'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of ForumPost */
export function hydrateForumPost(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // forum_id : number
    if ('forum_id' in obj) {
        const forum_id = obj['forum_id'];
        if (forum_id !== null && forum_id !== undefined) {
            if (typeof forum_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // thread_id : number
    if ('thread_id' in obj) {
        const thread_id = obj['thread_id'];
        if (thread_id !== null && thread_id !== undefined) {
            if (typeof thread_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // user_id : number
    if ('user_id' in obj) {
        const user_id = obj['user_id'];
        if (user_id !== null && user_id !== undefined) {
            if (typeof user_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_text : string
    if ('content_text' in obj) {
        const content_text = obj['content_text'];
        if (content_text !== null && content_text !== undefined) {
            if (typeof content_text !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_html : string
    if ('content_html' in obj) {
        const content_html = obj['content_html'];
        if (content_html !== null && content_html !== undefined) {
            if (typeof content_html !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // created_at : Date
    if ('created_at' in obj) {
        const created_at = obj['created_at'];
        if (created_at !== null && created_at !== undefined) {
            if (typeof created_at !== 'string')
                return false;
            obj['created_at'] = new Date(Date.parse(created_at));
        }
        else
            obj['created_at'] = null;
    }
    else
        obj['created_at'] = null;
    // updated_at : Date
    if ('updated_at' in obj) {
        const updated_at = obj['updated_at'];
        if (updated_at !== null && updated_at !== undefined) {
            if (typeof updated_at !== 'string')
                return false;
            obj['updated_at'] = new Date(Date.parse(updated_at));
        }
        else
            obj['updated_at'] = null;
    }
    else
        obj['updated_at'] = null;
    // forum : Forum
    if ('forum' in obj) {
        const forum = obj['forum'];
        if (forum !== null && forum !== undefined) {
            if (typeof forum !== 'object')
                return false;
            if (!hydrateForum(forum))
                return false;
        }
        else
            obj['forum'] = null;
    }
    else
        obj['forum'] = null;
    // thread : ForumThread
    if ('thread' in obj) {
        const thread = obj['thread'];
        if (thread !== null && thread !== undefined) {
            if (typeof thread !== 'object')
                return false;
            if (!hydrateForumThread(thread))
                return false;
        }
        else
            obj['thread'] = null;
    }
    else
        obj['thread'] = null;
    // user : User
    if ('user' in obj) {
        const user = obj['user'];
        if (user !== null && user !== undefined) {
            if (typeof user !== 'object')
                return false;
            if (!hydrateUser(user))
                return false;
        }
        else
            obj['user'] = null;
    }
    else
        obj['user'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of ForumThread */
export function hydrateForumThread(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // forum_id : number
    if ('forum_id' in obj) {
        const forum_id = obj['forum_id'];
        if (forum_id !== null && forum_id !== undefined) {
            if (typeof forum_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // user_id : number
    if ('user_id' in obj) {
        const user_id = obj['user_id'];
        if (user_id !== null && user_id !== undefined) {
            if (typeof user_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // title : string
    if ('title' in obj) {
        const title = obj['title'];
        if (title !== null && title !== undefined) {
            if (typeof title !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // stat_views : number
    if ('stat_views' in obj) {
        const stat_views = obj['stat_views'];
        if (stat_views !== null && stat_views !== undefined) {
            if (typeof stat_views !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // stat_posts : number
    if ('stat_posts' in obj) {
        const stat_posts = obj['stat_posts'];
        if (stat_posts !== null && stat_posts !== undefined) {
            if (typeof stat_posts !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // last_post_id : number
    if ('last_post_id' in obj) {
        const last_post_id = obj['last_post_id'];
        if (last_post_id !== null && last_post_id !== undefined) {
            if (typeof last_post_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // is_open : boolean
    if ('is_open' in obj) {
        const is_open = obj['is_open'];
        if (is_open !== null && is_open !== undefined) {
            if (typeof is_open !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // is_sticky : boolean
    if ('is_sticky' in obj) {
        const is_sticky = obj['is_sticky'];
        if (is_sticky !== null && is_sticky !== undefined) {
            if (typeof is_sticky !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // created_at : Date
    if ('created_at' in obj) {
        const created_at = obj['created_at'];
        if (created_at !== null && created_at !== undefined) {
            if (typeof created_at !== 'string')
                return false;
            obj['created_at'] = new Date(Date.parse(created_at));
        }
        else
            obj['created_at'] = null;
    }
    else
        obj['created_at'] = null;
    // updated_at : Date
    if ('updated_at' in obj) {
        const updated_at = obj['updated_at'];
        if (updated_at !== null && updated_at !== undefined) {
            if (typeof updated_at !== 'string')
                return false;
            obj['updated_at'] = new Date(Date.parse(updated_at));
        }
        else
            obj['updated_at'] = null;
    }
    else
        obj['updated_at'] = null;
    // forum : Forum
    if ('forum' in obj) {
        const forum = obj['forum'];
        if (forum !== null && forum !== undefined) {
            if (typeof forum !== 'object')
                return false;
            if (!hydrateForum(forum))
                return false;
        }
        else
            obj['forum'] = null;
    }
    else
        obj['forum'] = null;
    // user : User
    if ('user' in obj) {
        const user = obj['user'];
        if (user !== null && user !== undefined) {
            if (typeof user !== 'object')
                return false;
            if (!hydrateUser(user))
                return false;
        }
        else
            obj['user'] = null;
    }
    else
        obj['user'] = null;
    // last_post : ForumPost
    if ('last_post' in obj) {
        const last_post = obj['last_post'];
        if (last_post !== null && last_post !== undefined) {
            if (typeof last_post !== 'object')
                return false;
            if (!hydrateForumPost(last_post))
                return false;
        }
        else
            obj['last_post'] = null;
    }
    else
        obj['last_post'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Game */
export function hydrateGame(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // engine_id : number
    if ('engine_id' in obj) {
        const engine_id = obj['engine_id'];
        if (engine_id !== null && engine_id !== undefined) {
            if (typeof engine_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name_variants : string
    if ('name_variants' in obj) {
        const name_variants = obj['name_variants'];
        if (name_variants !== null && name_variants !== undefined) {
            if (typeof name_variants !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // abbreviation : string
    if ('abbreviation' in obj) {
        const abbreviation = obj['abbreviation'];
        if (abbreviation !== null && abbreviation !== undefined) {
            if (typeof abbreviation !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // orderindex : number
    if ('orderindex' in obj) {
        const orderindex = obj['orderindex'];
        if (orderindex !== null && orderindex !== undefined) {
            if (typeof orderindex !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // engine : Engine
    if ('engine' in obj) {
        const engine = obj['engine'];
        if (engine !== null && engine !== undefined) {
            if (typeof engine !== 'object')
                return false;
            if (!hydrateEngine(engine))
                return false;
        }
        else
            obj['engine'] = null;
    }
    else
        obj['engine'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Journal */
export function hydrateJournal(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of License */
export function hydrateLicense(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // description : string
    if ('description' in obj) {
        const description = obj['description'];
        if (description !== null && description !== undefined) {
            if (typeof description !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // orderindex : number
    if ('orderindex' in obj) {
        const orderindex = obj['orderindex'];
        if (orderindex !== null && orderindex !== undefined) {
            if (typeof orderindex !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Message */
export function hydrateMessage(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of MessageThread */
export function hydrateMessageThread(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of MessageThreadUser */
export function hydrateMessageThreadUser(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of MessageUser */
export function hydrateMessageUser(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of News */
export function hydrateNews(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Poll */
export function hydratePoll(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of PollItem */
export function hydratePollItem(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of PollItemVote */
export function hydratePollItemVote(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Reaction */
export function hydrateReaction(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // entity_type : string
    if ('entity_type' in obj) {
        const entity_type = obj['entity_type'];
        if (entity_type !== null && entity_type !== undefined) {
            if (typeof entity_type !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // entity_id : number
    if ('entity_id' in obj) {
        const entity_id = obj['entity_id'];
        if (entity_id !== null && entity_id !== undefined) {
            if (typeof entity_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // user_id : number
    if ('user_id' in obj) {
        const user_id = obj['user_id'];
        if (user_id !== null && user_id !== undefined) {
            if (typeof user_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // reaction_type_id : number
    if ('reaction_type_id' in obj) {
        const reaction_type_id = obj['reaction_type_id'];
        if (reaction_type_id !== null && reaction_type_id !== undefined) {
            if (typeof reaction_type_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // user : User
    if ('user' in obj) {
        const user = obj['user'];
        if (user !== null && user !== undefined) {
            if (typeof user !== 'object')
                return false;
            if (!hydrateUser(user))
                return false;
        }
        else
            obj['user'] = null;
    }
    else
        obj['user'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of ReactionType */
export function hydrateReactionType(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // is_image : boolean
    if ('is_image' in obj) {
        const is_image = obj['is_image'];
        if (is_image !== null && is_image !== undefined) {
            if (typeof is_image !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // value : string
    if ('value' in obj) {
        const value = obj['value'];
        if (value !== null && value !== undefined) {
            if (typeof value !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // orderindex : number
    if ('orderindex' in obj) {
        const orderindex = obj['orderindex'];
        if (orderindex !== null && orderindex !== undefined) {
            if (typeof orderindex !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Shout */
export function hydrateShout(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // user_id : number
    if ('user_id' in obj) {
        const user_id = obj['user_id'];
        if (user_id !== null && user_id !== undefined) {
            if (typeof user_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content : string
    if ('content' in obj) {
        const content = obj['content'];
        if (content !== null && content !== undefined) {
            if (typeof content !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // created_at : Date
    if ('created_at' in obj) {
        const created_at = obj['created_at'];
        if (created_at !== null && created_at !== undefined) {
            if (typeof created_at !== 'string')
                return false;
            obj['created_at'] = new Date(Date.parse(created_at));
        }
        else
            obj['created_at'] = null;
    }
    else
        obj['created_at'] = null;
    // updated_at : Date
    if ('updated_at' in obj) {
        const updated_at = obj['updated_at'];
        if (updated_at !== null && updated_at !== undefined) {
            if (typeof updated_at !== 'string')
                return false;
            obj['updated_at'] = new Date(Date.parse(updated_at));
        }
        else
            obj['updated_at'] = null;
    }
    else
        obj['updated_at'] = null;
    // user : User
    if ('user' in obj) {
        const user = obj['user'];
        if (user !== null && user !== undefined) {
            if (typeof user !== 'object')
                return false;
            if (!hydrateUser(user))
                return false;
        }
        else
            obj['user'] = null;
    }
    else
        obj['user'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of Motm */
export function hydrateMotm(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of VaultCategory */
export function hydrateVaultCategory(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // description : string
    if ('description' in obj) {
        const description = obj['description'];
        if (description !== null && description !== undefined) {
            if (typeof description !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // orderindex : number
    if ('orderindex' in obj) {
        const orderindex = obj['orderindex'];
        if (orderindex !== null && orderindex !== undefined) {
            if (typeof orderindex !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // adjective : string
    if ('adjective' in obj) {
        const adjective = obj['adjective'];
        if (adjective !== null && adjective !== undefined) {
            if (typeof adjective !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of VaultInclude */
export function hydrateVaultInclude(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // type_id : number
    if ('type_id' in obj) {
        const type_id = obj['type_id'];
        if (type_id !== null && type_id !== undefined) {
            if (typeof type_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // description : string
    if ('description' in obj) {
        const description = obj['description'];
        if (description !== null && description !== undefined) {
            if (typeof description !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // orderindex : number
    if ('orderindex' in obj) {
        const orderindex = obj['orderindex'];
        if (orderindex !== null && orderindex !== undefined) {
            if (typeof orderindex !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // vault_type : VaultType
    if ('vault_type' in obj) {
        const vault_type = obj['vault_type'];
        if (vault_type !== null && vault_type !== undefined) {
            if (typeof vault_type !== 'object')
                return false;
            if (!hydrateVaultType(vault_type))
                return false;
        }
        else
            obj['vault_type'] = null;
    }
    else
        obj['vault_type'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of VaultItem */
export function hydrateVaultItem(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // user_id : number
    if ('user_id' in obj) {
        const user_id = obj['user_id'];
        if (user_id !== null && user_id !== undefined) {
            if (typeof user_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // engine_id : number
    if ('engine_id' in obj) {
        const engine_id = obj['engine_id'];
        if (engine_id !== null && engine_id !== undefined) {
            if (typeof engine_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // game_id : number
    if ('game_id' in obj) {
        const game_id = obj['game_id'];
        if (game_id !== null && game_id !== undefined) {
            if (typeof game_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // category_id : number
    if ('category_id' in obj) {
        const category_id = obj['category_id'];
        if (category_id !== null && category_id !== undefined) {
            if (typeof category_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // type_id : number
    if ('type_id' in obj) {
        const type_id = obj['type_id'];
        if (type_id !== null && type_id !== undefined) {
            if (typeof type_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // license_id : number
    if ('license_id' in obj) {
        const license_id = obj['license_id'];
        if (license_id !== null && license_id !== undefined) {
            if (typeof license_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_text : string
    if ('content_text' in obj) {
        const content_text = obj['content_text'];
        if (content_text !== null && content_text !== undefined) {
            if (typeof content_text !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_html : string
    if ('content_html' in obj) {
        const content_html = obj['content_html'];
        if (content_html !== null && content_html !== undefined) {
            if (typeof content_html !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // is_hosted_externally : boolean
    if ('is_hosted_externally' in obj) {
        const is_hosted_externally = obj['is_hosted_externally'];
        if (is_hosted_externally !== null && is_hosted_externally !== undefined) {
            if (typeof is_hosted_externally !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // file_location : string
    if ('file_location' in obj) {
        const file_location = obj['file_location'];
        if (file_location !== null && file_location !== undefined) {
            if (typeof file_location !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // file_size : number
    if ('file_size' in obj) {
        const file_size = obj['file_size'];
        if (file_size !== null && file_size !== undefined) {
            if (typeof file_size !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // link_broken : boolean
    if ('link_broken' in obj) {
        const link_broken = obj['link_broken'];
        if (link_broken !== null && link_broken !== undefined) {
            if (typeof link_broken !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // flag_ratings : boolean
    if ('flag_ratings' in obj) {
        const flag_ratings = obj['flag_ratings'];
        if (flag_ratings !== null && flag_ratings !== undefined) {
            if (typeof flag_ratings !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // stat_views : number
    if ('stat_views' in obj) {
        const stat_views = obj['stat_views'];
        if (stat_views !== null && stat_views !== undefined) {
            if (typeof stat_views !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // stat_downloads : number
    if ('stat_downloads' in obj) {
        const stat_downloads = obj['stat_downloads'];
        if (stat_downloads !== null && stat_downloads !== undefined) {
            if (typeof stat_downloads !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // stat_ratings : number
    if ('stat_ratings' in obj) {
        const stat_ratings = obj['stat_ratings'];
        if (stat_ratings !== null && stat_ratings !== undefined) {
            if (typeof stat_ratings !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // stat_comments : number
    if ('stat_comments' in obj) {
        const stat_comments = obj['stat_comments'];
        if (stat_comments !== null && stat_comments !== undefined) {
            if (typeof stat_comments !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // stat_average_rating : number
    if ('stat_average_rating' in obj) {
        const stat_average_rating = obj['stat_average_rating'];
        if (stat_average_rating !== null && stat_average_rating !== undefined) {
            if (typeof stat_average_rating !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // created_at : Date
    if ('created_at' in obj) {
        const created_at = obj['created_at'];
        if (created_at !== null && created_at !== undefined) {
            if (typeof created_at !== 'string')
                return false;
            obj['created_at'] = new Date(Date.parse(created_at));
        }
        else
            obj['created_at'] = null;
    }
    else
        obj['created_at'] = null;
    // updated_at : Date
    if ('updated_at' in obj) {
        const updated_at = obj['updated_at'];
        if (updated_at !== null && updated_at !== undefined) {
            if (typeof updated_at !== 'string')
                return false;
            obj['updated_at'] = new Date(Date.parse(updated_at));
        }
        else
            obj['updated_at'] = null;
    }
    else
        obj['updated_at'] = null;
    // vault_screenshots : VaultScreenshot[]
    if ('vault_screenshots' in obj) {
        const vault_screenshots = obj['vault_screenshots'];
        if (vault_screenshots !== null && vault_screenshots !== undefined) {
            if (typeof vault_screenshots !== 'object')
                return false;
            if (!Array.isArray(vault_screenshots))
                return false;
            if (!vault_screenshots.every(hydrateVaultScreenshot))
                return false;
        }
        else
            obj['vault_screenshots'] = null;
    }
    else
        obj['vault_screenshots'] = null;
    // user : User
    if ('user' in obj) {
        const user = obj['user'];
        if (user !== null && user !== undefined) {
            if (typeof user !== 'object')
                return false;
            if (!hydrateUser(user))
                return false;
        }
        else
            obj['user'] = null;
    }
    else
        obj['user'] = null;
    // engine : Engine
    if ('engine' in obj) {
        const engine = obj['engine'];
        if (engine !== null && engine !== undefined) {
            if (typeof engine !== 'object')
                return false;
            if (!hydrateEngine(engine))
                return false;
        }
        else
            obj['engine'] = null;
    }
    else
        obj['engine'] = null;
    // game : Game
    if ('game' in obj) {
        const game = obj['game'];
        if (game !== null && game !== undefined) {
            if (typeof game !== 'object')
                return false;
            if (!hydrateGame(game))
                return false;
        }
        else
            obj['game'] = null;
    }
    else
        obj['game'] = null;
    // license : License
    if ('license' in obj) {
        const license = obj['license'];
        if (license !== null && license !== undefined) {
            if (typeof license !== 'object')
                return false;
            if (!hydrateLicense(license))
                return false;
        }
        else
            obj['license'] = null;
    }
    else
        obj['license'] = null;
    // vault_category : VaultCategory
    if ('vault_category' in obj) {
        const vault_category = obj['vault_category'];
        if (vault_category !== null && vault_category !== undefined) {
            if (typeof vault_category !== 'object')
                return false;
            if (!hydrateVaultCategory(vault_category))
                return false;
        }
        else
            obj['vault_category'] = null;
    }
    else
        obj['vault_category'] = null;
    // vault_type : VaultType
    if ('vault_type' in obj) {
        const vault_type = obj['vault_type'];
        if (vault_type !== null && vault_type !== undefined) {
            if (typeof vault_type !== 'object')
                return false;
            if (!hydrateVaultType(vault_type))
                return false;
        }
        else
            obj['vault_type'] = null;
    }
    else
        obj['vault_type'] = null;
    // vault_includes : VaultInclude[]
    if ('vault_includes' in obj) {
        const vault_includes = obj['vault_includes'];
        if (vault_includes !== null && vault_includes !== undefined) {
            if (typeof vault_includes !== 'object')
                return false;
            if (!Array.isArray(vault_includes))
                return false;
            if (!vault_includes.every(hydrateVaultInclude))
                return false;
        }
        else
            obj['vault_includes'] = null;
    }
    else
        obj['vault_includes'] = null;
    // vault_item_reviews : VaultItemReview[]
    if ('vault_item_reviews' in obj) {
        const vault_item_reviews = obj['vault_item_reviews'];
        if (vault_item_reviews !== null && vault_item_reviews !== undefined) {
            if (typeof vault_item_reviews !== 'object')
                return false;
            if (!Array.isArray(vault_item_reviews))
                return false;
            if (!vault_item_reviews.every(hydrateVaultItemReview))
                return false;
        }
        else
            obj['vault_item_reviews'] = null;
    }
    else
        obj['vault_item_reviews'] = null;
    // motms : Motm[]
    if ('motms' in obj) {
        const motms = obj['motms'];
        if (motms !== null && motms !== undefined) {
            if (typeof motms !== 'object')
                return false;
            if (!Array.isArray(motms))
                return false;
            if (!motms.every(hydrateMotm))
                return false;
        }
        else
            obj['motms'] = null;
    }
    else
        obj['motms'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of VaultItemInclude */
export function hydrateVaultItemInclude(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of VaultItemReview */
export function hydrateVaultItemReview(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of VaultScreenshot */
export function hydrateVaultScreenshot(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // item_id : number
    if ('item_id' in obj) {
        const item_id = obj['item_id'];
        if (item_id !== null && item_id !== undefined) {
            if (typeof item_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // is_primary : boolean
    if ('is_primary' in obj) {
        const is_primary = obj['is_primary'];
        if (is_primary !== null && is_primary !== undefined) {
            if (typeof is_primary !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // image_thumb : string
    if ('image_thumb' in obj) {
        const image_thumb = obj['image_thumb'];
        if (image_thumb !== null && image_thumb !== undefined) {
            if (typeof image_thumb !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // image_small : string
    if ('image_small' in obj) {
        const image_small = obj['image_small'];
        if (image_small !== null && image_small !== undefined) {
            if (typeof image_small !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // image_medium : string
    if ('image_medium' in obj) {
        const image_medium = obj['image_medium'];
        if (image_medium !== null && image_medium !== undefined) {
            if (typeof image_medium !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // image_large : string
    if ('image_large' in obj) {
        const image_large = obj['image_large'];
        if (image_large !== null && image_large !== undefined) {
            if (typeof image_large !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // image_full : string
    if ('image_full' in obj) {
        const image_full = obj['image_full'];
        if (image_full !== null && image_full !== undefined) {
            if (typeof image_full !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // image_size : number
    if ('image_size' in obj) {
        const image_size = obj['image_size'];
        if (image_size !== null && image_size !== undefined) {
            if (typeof image_size !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // order_index : number
    if ('order_index' in obj) {
        const order_index = obj['order_index'];
        if (order_index !== null && order_index !== undefined) {
            if (typeof order_index !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // created_at : Date
    if ('created_at' in obj) {
        const created_at = obj['created_at'];
        if (created_at !== null && created_at !== undefined) {
            if (typeof created_at !== 'string')
                return false;
            obj['created_at'] = new Date(Date.parse(created_at));
        }
        else
            obj['created_at'] = null;
    }
    else
        obj['created_at'] = null;
    // vault_item : VaultItem
    if ('vault_item' in obj) {
        const vault_item = obj['vault_item'];
        if (vault_item !== null && vault_item !== undefined) {
            if (typeof vault_item !== 'object')
                return false;
            if (!hydrateVaultItem(vault_item))
                return false;
        }
        else
            obj['vault_item'] = null;
    }
    else
        obj['vault_item'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of VaultType */
export function hydrateVaultType(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // orderindex : number
    if ('orderindex' in obj) {
        const orderindex = obj['orderindex'];
        if (orderindex !== null && orderindex !== undefined) {
            if (typeof orderindex !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of WikiObject */
export function hydrateWikiObject(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // type_id : number
    if ('type_id' in obj) {
        const type_id = obj['type_id'];
        if (type_id !== null && type_id !== undefined) {
            if (typeof type_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // current_revision_id : number
    if ('current_revision_id' in obj) {
        const current_revision_id = obj['current_revision_id'];
        if (current_revision_id !== null && current_revision_id !== undefined) {
            if (typeof current_revision_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // permission_id : number
    if ('permission_id' in obj) {
        const permission_id = obj['permission_id'];
        if (permission_id !== null && permission_id !== undefined) {
            if (typeof permission_id !== 'number')
                return false;
        }
        else
            obj['permission_id'] = null;
    }
    else
        obj['permission_id'] = null;
    // stat_comments : number
    if ('stat_comments' in obj) {
        const stat_comments = obj['stat_comments'];
        if (stat_comments !== null && stat_comments !== undefined) {
            if (typeof stat_comments !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // flag_locked : boolean
    if ('flag_locked' in obj) {
        const flag_locked = obj['flag_locked'];
        if (flag_locked !== null && flag_locked !== undefined) {
            if (typeof flag_locked !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // created_at : Date
    if ('created_at' in obj) {
        const created_at = obj['created_at'];
        if (created_at !== null && created_at !== undefined) {
            if (typeof created_at !== 'string')
                return false;
            obj['created_at'] = new Date(Date.parse(created_at));
        }
        else
            obj['created_at'] = null;
    }
    else
        obj['created_at'] = null;
    // updated_at : Date
    if ('updated_at' in obj) {
        const updated_at = obj['updated_at'];
        if (updated_at !== null && updated_at !== undefined) {
            if (typeof updated_at !== 'string')
                return false;
            obj['updated_at'] = new Date(Date.parse(updated_at));
        }
        else
            obj['updated_at'] = null;
    }
    else
        obj['updated_at'] = null;
    // current_revision : WikiRevision
    if ('current_revision' in obj) {
        const current_revision = obj['current_revision'];
        if (current_revision !== null && current_revision !== undefined) {
            if (typeof current_revision !== 'object')
                return false;
            if (!hydrateWikiRevision(current_revision))
                return false;
        }
        else
            obj['current_revision'] = null;
    }
    else
        obj['current_revision'] = null;
    // permission : Permission
    if ('permission' in obj) {
        const permission = obj['permission'];
        if (permission !== null && permission !== undefined) {
            if (typeof permission !== 'object')
                return false;
            if (!hydratePermission(permission))
                return false;
        }
        else
            obj['permission'] = null;
    }
    else
        obj['permission'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of WikiRevision */
export function hydrateWikiRevision(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // object_id : number
    if ('object_id' in obj) {
        const object_id = obj['object_id'];
        if (object_id !== null && object_id !== undefined) {
            if (typeof object_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // user_id : number
    if ('user_id' in obj) {
        const user_id = obj['user_id'];
        if (user_id !== null && user_id !== undefined) {
            if (typeof user_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // is_active : boolean
    if ('is_active' in obj) {
        const is_active = obj['is_active'];
        if (is_active !== null && is_active !== undefined) {
            if (typeof is_active !== 'boolean')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // slug : string
    if ('slug' in obj) {
        const slug = obj['slug'];
        if (slug !== null && slug !== undefined) {
            if (typeof slug !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // title : string
    if ('title' in obj) {
        const title = obj['title'];
        if (title !== null && title !== undefined) {
            if (typeof title !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_text : string
    if ('content_text' in obj) {
        const content_text = obj['content_text'];
        if (content_text !== null && content_text !== undefined) {
            if (typeof content_text !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_html : string
    if ('content_html' in obj) {
        const content_html = obj['content_html'];
        if (content_html !== null && content_html !== undefined) {
            if (typeof content_html !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // content_plain : string
    if ('content_plain' in obj) {
        const content_plain = obj['content_plain'];
        if (content_plain !== null && content_plain !== undefined) {
            if (typeof content_plain !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // message : string
    if ('message' in obj) {
        const message = obj['message'];
        if (message !== null && message !== undefined) {
            if (typeof message !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // created_at : Date
    if ('created_at' in obj) {
        const created_at = obj['created_at'];
        if (created_at !== null && created_at !== undefined) {
            if (typeof created_at !== 'string')
                return false;
            obj['created_at'] = new Date(Date.parse(created_at));
        }
        else
            obj['created_at'] = null;
    }
    else
        obj['created_at'] = null;
    // wiki_object : WikiObject
    if ('wiki_object' in obj) {
        const wiki_object = obj['wiki_object'];
        if (wiki_object !== null && wiki_object !== undefined) {
            if (typeof wiki_object !== 'object')
                return false;
            if (!hydrateWikiObject(wiki_object))
                return false;
        }
        else
            obj['wiki_object'] = null;
    }
    else
        obj['wiki_object'] = null;
    // user : User
    if ('user' in obj) {
        const user = obj['user'];
        if (user !== null && user !== undefined) {
            if (typeof user !== 'object')
                return false;
            if (!hydrateUser(user))
                return false;
        }
        else
            obj['user'] = null;
    }
    else
        obj['user'] = null;
    // wiki_revision_metas : WikiRevisionMeta[]
    if ('wiki_revision_metas' in obj) {
        const wiki_revision_metas = obj['wiki_revision_metas'];
        if (wiki_revision_metas !== null && wiki_revision_metas !== undefined) {
            if (typeof wiki_revision_metas !== 'object')
                return false;
            if (!Array.isArray(wiki_revision_metas))
                return false;
            if (!wiki_revision_metas.every(hydrateWikiRevisionMeta))
                return false;
        }
        else
            obj['wiki_revision_metas'] = null;
    }
    else
        obj['wiki_revision_metas'] = null;
    // wiki_revision_books : WikiRevisionBook[]
    if ('wiki_revision_books' in obj) {
        const wiki_revision_books = obj['wiki_revision_books'];
        if (wiki_revision_books !== null && wiki_revision_books !== undefined) {
            if (typeof wiki_revision_books !== 'object')
                return false;
            if (!Array.isArray(wiki_revision_books))
                return false;
            if (!wiki_revision_books.every(hydrateWikiRevisionBook))
                return false;
        }
        else
            obj['wiki_revision_books'] = null;
    }
    else
        obj['wiki_revision_books'] = null;
    // wiki_revision_credits : WikiRevisionCredit[]
    if ('wiki_revision_credits' in obj) {
        const wiki_revision_credits = obj['wiki_revision_credits'];
        if (wiki_revision_credits !== null && wiki_revision_credits !== undefined) {
            if (typeof wiki_revision_credits !== 'object')
                return false;
            if (!Array.isArray(wiki_revision_credits))
                return false;
            if (!wiki_revision_credits.every(hydrateWikiRevisionCredit))
                return false;
        }
        else
            obj['wiki_revision_credits'] = null;
    }
    else
        obj['wiki_revision_credits'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of WikiRevisionBook */
export function hydrateWikiRevisionBook(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // revision_id : number
    if ('revision_id' in obj) {
        const revision_id = obj['revision_id'];
        if (revision_id !== null && revision_id !== undefined) {
            if (typeof revision_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // book_name : string
    if ('book_name' in obj) {
        const book_name = obj['book_name'];
        if (book_name !== null && book_name !== undefined) {
            if (typeof book_name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // chapter_name : string
    if ('chapter_name' in obj) {
        const chapter_name = obj['chapter_name'];
        if (chapter_name !== null && chapter_name !== undefined) {
            if (typeof chapter_name !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // chapter_number : number
    if ('chapter_number' in obj) {
        const chapter_number = obj['chapter_number'];
        if (chapter_number !== null && chapter_number !== undefined) {
            if (typeof chapter_number !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // page_number : number
    if ('page_number' in obj) {
        const page_number = obj['page_number'];
        if (page_number !== null && page_number !== undefined) {
            if (typeof page_number !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // wiki_revision : WikiRevision
    if ('wiki_revision' in obj) {
        const wiki_revision = obj['wiki_revision'];
        if (wiki_revision !== null && wiki_revision !== undefined) {
            if (typeof wiki_revision !== 'object')
                return false;
            if (!hydrateWikiRevision(wiki_revision))
                return false;
        }
        else
            obj['wiki_revision'] = null;
    }
    else
        obj['wiki_revision'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of WikiRevisionCredit */
export function hydrateWikiRevisionCredit(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // type : string
    if ('type' in obj) {
        const type = obj['type'];
        if (type !== null && type !== undefined) {
            if (typeof type !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // revision_id : number
    if ('revision_id' in obj) {
        const revision_id = obj['revision_id'];
        if (revision_id !== null && revision_id !== undefined) {
            if (typeof revision_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // description : string
    if ('description' in obj) {
        const description = obj['description'];
        if (description !== null && description !== undefined) {
            if (typeof description !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // user_id : number
    if ('user_id' in obj) {
        const user_id = obj['user_id'];
        if (user_id !== null && user_id !== undefined) {
            if (typeof user_id !== 'number')
                return false;
        }
        else
            obj['user_id'] = null;
    }
    else
        obj['user_id'] = null;
    // name : string
    if ('name' in obj) {
        const name = obj['name'];
        if (name !== null && name !== undefined) {
            if (typeof name !== 'string')
                return false;
        }
        else
            obj['name'] = null;
    }
    else
        obj['name'] = null;
    // url : string
    if ('url' in obj) {
        const url = obj['url'];
        if (url !== null && url !== undefined) {
            if (typeof url !== 'string')
                return false;
        }
        else
            obj['url'] = null;
    }
    else
        obj['url'] = null;
    // wayback_url : string
    if ('wayback_url' in obj) {
        const wayback_url = obj['wayback_url'];
        if (wayback_url !== null && wayback_url !== undefined) {
            if (typeof wayback_url !== 'string')
                return false;
        }
        else
            obj['wayback_url'] = null;
    }
    else
        obj['wayback_url'] = null;
    // user : User
    if ('user' in obj) {
        const user = obj['user'];
        if (user !== null && user !== undefined) {
            if (typeof user !== 'object')
                return false;
            if (!hydrateUser(user))
                return false;
        }
        else
            obj['user'] = null;
    }
    else
        obj['user'] = null;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of WikiRevisionMeta */
export function hydrateWikiRevisionMeta(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    // id : number
    if ('id' in obj) {
        const id = obj['id'];
        if (id !== null && id !== undefined) {
            if (typeof id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // revision_id : number
    if ('revision_id' in obj) {
        const revision_id = obj['revision_id'];
        if (revision_id !== null && revision_id !== undefined) {
            if (typeof revision_id !== 'number')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // key : string
    if ('key' in obj) {
        const key = obj['key'];
        if (key !== null && key !== undefined) {
            if (typeof key !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    // value : string
    if ('value' in obj) {
        const value = obj['value'];
        if (value !== null && value !== undefined) {
            if (typeof value !== 'string')
                return false;
        }
        else
            return false;
    }
    else
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of WikiType */
export function hydrateWikiType(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
/** Perform an in-place hydrate of the object and return true if it is a valid instance of WikiUpload */
export function hydrateWikiUpload(obj) {
    if (typeof obj !== 'object' || obj === null || obj === undefined)
        return false;
    return true;
}
;
